<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\Review;
use App\Models\StockAlert;
use App\Models\User;
use App\Services\CloudinaryService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;

class StorefrontController extends Controller
{
    public function home(): View
    {
        return view('storefront.home', [
            'categories' => Category::query()->where('is_active', true)->orderBy('sort_order')->get(),
            'featuredProducts' => Product::query()->where('is_active', true)->with(['category', 'priceTiers'])->latest()->take(8)->get(),
            'heroPromotions' => Coupon::query()->promoted()->available()->latest()->orderByDesc('id')->take(5)->get(),
            'showcaseProducts' => $this->showcaseProducts(),
        ]);
    }

    public function index(Request $request): View
    {
        return view('storefront.index', $this->listingData($request));
    }

    public function category(Request $request, Category $category): View
    {
        abort_unless($category->is_active, 404);

        return view('storefront.index', $this->listingData($request, $category));
    }

    public function show(Request $request, Product $product): View
    {
        abort_unless($product->is_active, 404);

        $product->load(['category', 'priceTiers']);
        $product->setRelation('priceTiers', $product->priceTiers->where('price_group', 'retail')->values());

        return view('storefront.show', [
            'product' => $product,
            'displayPrice' => $product->priceFor((int) $product->moq),
            'relatedProducts' => Product::query()
                ->where('category_id', $product->category_id)
                ->where('id', '!=', $product->id)
                ->where('is_active', true)
                ->with(['category', 'priceTiers'])
                ->take(4)
                ->get(),
            'reviews' => $product->reviews()
                ->where(function (Builder $query) use ($request): void {
                    $query->where('is_approved', true);

                    if ($request->user()) {
                        $query->orWhere('user_id', $request->user()->id);
                    }
                })
                ->with('user')->latest()->orderByDesc('id')->take(8)->get(),
            'canReview' => $request->user() && $this->hasPurchasedProduct($request->user(), $product),
        ]);
    }

    public function suggest(Request $request): JsonResponse
    {
        $term = trim($request->string('q')->toString());

        if (mb_strlen($term) < 2) {
            return response()->json([]);
        }

        $products = Product::query()
            ->where('is_active', true)
            ->where(function (Builder $query) use ($term): void {
                $query->where('name', 'like', "%{$term}%")
                    ->orWhere('sku', 'like', "%{$term}%")
                    ->orWhere('mpn', 'like', "%{$term}%");
            })
            ->orderByRaw('CASE WHEN sku = ? THEN 0 WHEN mpn = ? THEN 1 ELSE 2 END', [$term, $term])
            ->take(8)
            ->get(['id', 'name', 'slug', 'sku', 'mpn', 'price', 'stock']);

        return response()->json($products->map(fn (Product $product): array => [
            'name' => $product->name,
            'sku' => $product->sku,
            'price' => number_format((float) $product->price, 0, ',', '.').'₫',
            'url' => route('products.show', $product),
            'in_stock' => $product->stock - $product->reserved_stock > 0,
        ]));
    }

    public function sitemap(): Response
    {
        return response()
            ->view('sitemap', [
                'products' => Product::query()->where('is_active', true)->get(['slug', 'updated_at']),
                'categories' => Category::query()->where('is_active', true)->get(['slug', 'updated_at']),
            ])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function review(Request $request, Product $product, CloudinaryService $cloudinary): RedirectResponse
    {
        abort_unless($product->is_active, 404);
        $reviewUrl = route('products.show', $product).'#product-reviews';

        if (! $this->hasPurchasedProduct($request->user(), $product)) {
            throw ValidationException::withMessages(['review' => 'Bạn cần hoàn tất đơn mua sản phẩm trước khi đánh giá.'])->redirectTo($reviewUrl);
        }

        try {
            $data = $request->validate([
                'rating' => ['required', 'numeric', 'in:1,1.5,2,2.5,3,3.5,4,4.5,5'],
                'body' => ['nullable', 'string', 'max:2000'],
                'images' => ['nullable', 'array', 'max:5'],
                'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096', 'dimensions:max_width=8000,max_height=8000'],
                'video' => ['nullable', 'file', 'mimes:mp4,mov,webm', 'max:51200'],
            ], [
                'rating.required' => 'Vui lòng chọn số sao cho đánh giá.',
                'rating.in' => 'Số sao phải từ 1 đến 5, theo từng nửa sao.',
                'body.max' => 'Nội dung đánh giá không được vượt quá 2.000 ký tự.',
                'images.array' => 'Vui lòng chọn các tệp hình ảnh hợp lệ.',
                'images.max' => 'Bạn chỉ có thể gửi tối đa 5 ảnh.',
                'images.*.image' => 'Tệp ảnh phải là hình ảnh hợp lệ.',
                'images.*.mimes' => 'Ảnh phải có định dạng JPG, PNG hoặc WebP.',
                'images.*.max' => 'Mỗi ảnh không được vượt quá 4 MB.',
                'images.*.dimensions' => 'Chiều rộng và chiều cao ảnh không được vượt quá 8.000 pixel.',
                'video.file' => 'Vui lòng chọn tệp video hợp lệ.',
                'video.mimes' => 'Video phải có định dạng MP4, MOV hoặc WebM.',
                'video.max' => 'Video không được vượt quá 50 MB.',
            ]);
        } catch (ValidationException $exception) {
            throw $exception->redirectTo($reviewUrl);
        }

        $uploadedImages = $request->file('images', []);
        unset($data['images'], $data['video']);

        $imageUrls = [];

        foreach ($uploadedImages as $uploadedImage) {
            try {
                $imageUrls[] = $cloudinary->uploadReviewImage($uploadedImage);
            } catch (RuntimeException $exception) {
                throw ValidationException::withMessages(['images' => $exception->getMessage()])->redirectTo($reviewUrl);
            }
        }

        $data['images'] = $imageUrls === [] ? null : $imageUrls;

        if ($request->hasFile('video')) {
            try {
                $data['video_url'] = $cloudinary->uploadReviewVideo($request->file('video'));
            } catch (RuntimeException $exception) {
                throw ValidationException::withMessages(['video' => $exception->getMessage()])->redirectTo($reviewUrl);
            }
        }

        Review::query()->create($data + [
            'product_id' => $product->id,
            'user_id' => $request->user()->id,
            'video_url' => null,
            'is_approved' => false,
        ]);

        return redirect()->to($reviewUrl)->with('review_success', 'Đánh giá đã được lưu và đang chờ duyệt.');
    }

    private function hasPurchasedProduct(User $user, Product $product): bool
    {
        return $user->orders()->where('status', 'completed')
            ->whereHas('items', fn (Builder $query): Builder => $query->where('product_id', $product->id))
            ->exists();
    }

    public function restock(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate(['email' => ['required', 'email', 'max:255']]);

        if ($product->availableStock() > 0) {
            return back()->with('success', 'Sản phẩm đang có hàng.');
        }

        StockAlert::query()->updateOrCreate(
            ['product_id' => $product->id, 'email' => mb_strtolower($data['email'])],
            ['notified_at' => null],
        );

        return back()->with('success', 'Đã đăng ký nhận email khi sản phẩm có hàng trở lại.');
    }

    /** @return array<string, mixed> */
    private function listingData(Request $request, ?Category $category = null): array
    {
        $data = $request->validate(['voucher' => ['nullable', 'string', 'max:60']]);
        $vouchers = Coupon::query()->promoted()->available()->orderBy('sort_order')->orderBy('id')->get();
        $voucherCode = strtoupper(trim($data['voucher'] ?? ''));
        $voucher = $voucherCode !== '' ? $vouchers->firstWhere('code', $voucherCode) : null;

        abort_if($voucherCode !== '' && $voucher === null, 404);

        $query = Product::query()->where('is_active', true);

        if ($voucher && ! empty($voucher->category_slugs)) {
            $query->whereHas('category', fn (Builder $query): Builder => $query->whereIn('slug', $voucher->category_slugs));
        }

        if ($category) {
            $categoryIds = $category->children()->pluck('id')->prepend($category->id);
            $query->whereIn('category_id', $categoryIds);
        }

        $filterQuery = clone $query;
        $term = trim($request->string('q')->toString());

        if ($term !== '') {
            $query->where(function (Builder $builder) use ($term): void {
                $builder->where('name', 'like', "%{$term}%")
                    ->orWhere('sku', 'like', "%{$term}%")
                    ->orWhere('mpn', 'like', "%{$term}%")
                    ->orWhere('brand', 'like', "%{$term}%");
            });
        }

        if ($request->filled('brand')) {
            $query->where('brand', $request->string('brand')->toString());
        }

        if ($request->boolean('in_stock')) {
            $query->whereColumn('stock', '>', 'reserved_stock');
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->integer('min_price'));
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->integer('max_price'));
        }

        foreach ((array) $request->input('spec', []) as $key => $value) {
            if (is_string($key) && preg_match('/^[\pL\pN_-]{1,50}$/u', $key) === 1 && is_scalar($value) && $value !== '') {
                $query->where("specifications->$key", (string) $value);
            }
        }

        match ($request->string('sort')->toString()) {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'name' => $query->orderBy('name'),
            default => $query->latest(),
        };

        $products = $query->orderBy('id')->with(['category', 'priceTiers'])->paginate(16)->withQueryString();
        $filters = (clone $filterQuery)
            ->whereNotNull('brand')->distinct()->orderBy('brand')->pluck('brand');
        $specFilters = (clone $filterQuery)
            ->orderBy('id')
            ->take(500)
            ->get(['specifications'])
            ->flatMap(fn (Product $product) => collect((array) $product->specifications)
                ->map(fn ($value, $name): array => ['name' => (string) $name, 'value' => (string) $value]))
            ->groupBy('name')
            ->map(fn ($values): array => $values->pluck('value')->filter()->unique()->take(12)->values()->all())
            ->take(6)
            ->all();

        return [
            'products' => $products,
            'favoriteProductIds' => $request->user()?->favoriteProducts()
                ->whereIn('products.id', $products->getCollection()->modelKeys())
                ->pluck('products.id')->all() ?? [],
            'categories' => Category::query()->where('is_active', true)->orderBy('sort_order')->get(),
            'brands' => $filters,
            'voucher' => $voucher,
            'vouchers' => $vouchers,
            'specFilters' => $specFilters,
            'category' => $category,
            'term' => $term,
        ];
    }

    /** @return EloquentCollection<int, Product> */
    private function showcaseProducts(): EloquentCollection
    {
        $skus = ['BOARD-ARDUINO-UNO-R3', 'BOARD-ESP32-DEVKIT', 'MOD-DHT22'];

        return Product::query()
            ->where('is_active', true)
            ->whereNotNull('image_url')
            ->where('image_url', '!=', '')
            ->with(['category', 'priceTiers'])
            ->orderByRaw('CASE sku WHEN ? THEN 0 WHEN ? THEN 1 WHEN ? THEN 2 ELSE 3 END', $skus)
            ->latest()
            ->take(10)
            ->get();
    }
}
