<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Manufacturer;
use App\Models\PriceTier;
use App\Models\Product;
use App\Services\AuditLogService;
use App\Services\CloudinaryService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;

class ProductController extends Controller
{
    public function __construct(private CloudinaryService $cloudinary) {}

    public function index(Request $request): View
    {
        $stats = [
            'total' => Product::query()->count(),
            'active' => Product::query()->where('is_active', true)->count(),
            'low_stock' => Product::query()->where('is_active', true)->whereRaw('stock > reserved_stock AND stock <= reserved_stock + minimum_stock')->count(),
            'hidden' => Product::query()->where('is_active', false)->count(),
        ];

        $products = Product::query()
            ->with(['category', 'manufacturer'])
            ->when($request->filled('q'), function ($query) use ($request): void {
                $term = '%'.$request->string('q')->toString().'%';
                $query->where(fn ($builder) => $builder
                    ->where('name', 'like', $term)
                    ->orWhere('sku', 'like', $term)
                    ->orWhere('mpn', 'like', $term)
                    ->orWhereHas('manufacturer', fn ($manufacturerQuery) => $manufacturerQuery->where('name', 'like', $term)));
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.products.index', ['products' => $products, 'stats' => $stats]);
    }

    public function create(): View
    {
        return view('admin.products.form', [
            'product' => new Product,
            'categories' => $this->categories(),
            'manufacturers' => $this->manufacturers(),
            'retailTiers' => collect(),
        ]);
    }

    public function store(Request $request, AuditLogService $auditLogs): RedirectResponse
    {
        $data = $this->validatedData($request);
        $tiers = $data['tiers'] ?? [];
        unset($data['tiers']);
        $data = [...$data, ...$this->generateProductCodes()];
        $data['slug'] = $this->uniqueSlug($data['name']);
        $data['specifications'] = $this->parseSpecifications((string) ($data['specifications_text'] ?? ''));
        unset($data['specifications_text']);

        DB::transaction(function () use ($data, $tiers, $request, $auditLogs): void {
            $product = Product::query()->create($data);
            $this->savePriceTiers($product, $tiers);

            $auditLogs->record('product.created', $product, null, $product->only(['sku', 'mpn', 'manufacturer_id', 'price', 'is_active']), $request->user());
        });

        return redirect()->route('admin.products.index')->with('success', 'Sản phẩm đã được tạo.');
    }

    public function edit(Product $product): View
    {
        $product->load('priceTiers');
        $priceTiers = $product->priceTiers;

        return view('admin.products.form', [
            'product' => $product,
            'categories' => $this->categories($product),
            'manufacturers' => $this->manufacturers($product),
            'retailTiers' => $priceTiers->where('price_group', 'retail')->values(),
        ]);
    }

    public function update(Request $request, Product $product, AuditLogService $auditLogs): RedirectResponse
    {
        $oldValues = $product->only(['sku', 'manufacturer_id', 'price', 'is_active']);
        $data = $this->validatedData($request, $product);
        $tiers = $data['tiers'] ?? [];
        unset($data['tiers']);
        $data['slug'] = $product->name === $data['name']
            ? $product->slug
            : $this->uniqueSlug($data['name']);
        $data['specifications'] = $this->parseSpecifications((string) ($data['specifications_text'] ?? ''));
        unset($data['specifications_text']);

        DB::transaction(function () use ($product, $data, $oldValues, $tiers, $request, $auditLogs): void {
            $product->update($data);

            $product->priceTiers()->where('price_group', 'retail')->delete();
            $this->savePriceTiers($product, $tiers);
            $auditLogs->record('product.updated', $product, $oldValues, $product->only(['sku', 'manufacturer_id', 'price', 'is_active']), $request->user());
        });

        if ($oldValues['is_active'] && ! $product->is_active) {
            return redirect()->route('admin.products.index')->with('success', 'Sản phẩm đã ngừng kinh doanh. Thông tin và lịch sử được giữ lại.');
        }

        return redirect()->route('admin.products.index')->with('success', 'Sản phẩm đã được cập nhật.');
    }

    public function destroy(Product $product, Request $request, AuditLogService $auditLogs): RedirectResponse
    {
        $deleted = DB::transaction(function () use ($product, $request, $auditLogs): bool {
            $lockedProduct = Product::query()->lockForUpdate()->findOrFail($product->getKey());

            if ($lockedProduct->hasDeletionDependencies()) {
                return false;
            }

            $auditLogs->record('product.deleted', $lockedProduct, $lockedProduct->only(['sku', 'name', 'manufacturer_id', 'price', 'is_active']), null, $request->user());
            $lockedProduct->delete();

            return true;
        });

        if (! $deleted) {
            return back()->with('error', 'Không thể xóa sản phẩm còn tồn kho, đang được giữ hoặc có lịch sử đơn hàng, báo giá, đánh giá, kho hay giỏ hàng. Hãy ngừng kinh doanh để giữ lại dữ liệu.');
        }

        return redirect()->route('admin.products.index')->with('success', 'Sản phẩm đã được xóa.');
    }

    /** @return array<string, mixed> */
    private function validatedData(Request $request, ?Product $product = null): array
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'manufacturer_id' => ['nullable', 'integer', Rule::exists('manufacturers', 'id')],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'specifications_text' => ['nullable', 'string', 'max:5000'],
            'image_url' => ['nullable', 'string', 'url:http,https', 'max:2048'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'datasheet_url' => ['nullable', 'string', 'url:http,https', 'max:2048'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999'],
            'compare_at_price' => ['nullable', 'numeric', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'tiers' => ['nullable', 'array', 'max:5'],
            'tiers.*.minimum_quantity' => ['nullable', 'integer', 'min:2', 'max:1000000'],
            'tiers.*.unit_price' => ['nullable', 'numeric', 'min:0', 'max:9999999999'],
        ], [
            'image.image' => 'Vui lòng chọn một tệp ảnh hợp lệ.',
            'image.mimes' => 'Ảnh sản phẩm phải có định dạng JPG, PNG hoặc WebP.',
            'image.max' => 'Ảnh sản phẩm không được lớn hơn 5 MB.',
            'image.uploaded' => 'Không nhận được ảnh tải lên. Vui lòng chọn lại ảnh và thử lại.',
        ]);

        $this->validateTierRows($validated['tiers'] ?? []);

        $category = Category::query()->findOrFail((int) $validated['category_id']);

        if (! $category->is_active && $category->getKey() !== $product?->category_id) {
            throw ValidationException::withMessages([
                'category_id' => 'Chỉ có thể chuyển sản phẩm vào danh mục đang hoạt động. Hãy chọn danh mục khác để tiếp tục.',
            ]);
        }

        if ($request->hasFile('image')) {
            try {
                $validated['image_url'] = $this->cloudinary->uploadProductImage($request->file('image'));
            } catch (RuntimeException $exception) {
                throw ValidationException::withMessages(['image' => $exception->getMessage()]);
            }
        }

        unset($validated['image']);

        return $validated + [
            'moq' => $product?->moq ?? 1,
            'is_rohs' => $product?->is_rohs ?? false,
            'is_esd_sensitive' => $product?->is_esd_sensitive ?? false,
            'allow_backorder' => $product?->allow_backorder ?? false,
            'backorder_eta' => $product?->backorder_eta?->format('Y-m-d'),
            'is_active' => $request->boolean('is_active'),
        ];
    }

    /** @return array{sku: string, mpn: string} */
    private function generateProductCodes(): array
    {
        do {
            $identifier = Str::upper((string) Str::ulid());
            $sku = 'LK-'.$identifier;
            $mpn = 'SYS-MPN-'.$identifier;
        } while (Product::query()->where('sku', $sku)->orWhere('mpn', $mpn)->exists());

        return [
            'sku' => $sku,
            'mpn' => $mpn,
        ];
    }

    /** @param array<int, array{minimum_quantity?: int|string|null, unit_price?: int|float|string|null}> $tiers */
    private function validateTierRows(array $tiers): void
    {
        $minimumQuantities = [];

        foreach ($tiers as $index => $tier) {
            $minimumQuantity = $tier['minimum_quantity'] ?? null;
            $unitPrice = $tier['unit_price'] ?? null;
            $hasMinimumQuantity = $minimumQuantity !== null && $minimumQuantity !== '';
            $hasUnitPrice = $unitPrice !== null && $unitPrice !== '';

            if ($hasMinimumQuantity !== $hasUnitPrice) {
                throw ValidationException::withMessages([
                    "tiers.{$index}.unit_price" => 'Hãy nhập cả số lượng và đơn giá, hoặc để trống cả hai ô của bậc giá.',
                ]);
            }

            if (! $hasMinimumQuantity) {
                continue;
            }

            $minimumQuantity = (int) $minimumQuantity;

            if (isset($minimumQuantities[$minimumQuantity])) {
                throw ValidationException::withMessages([
                    "tiers.{$index}.minimum_quantity" => 'Mỗi bậc giá cần một số lượng bắt đầu khác nhau.',
                ]);
            }

            $minimumQuantities[$minimumQuantity] = true;
        }
    }

    /** @param array<int, array{minimum_quantity?: int|string|null, unit_price?: int|float|string|null}> $tiers */
    private function savePriceTiers(Product $product, array $tiers): void
    {
        $validTiers = collect($tiers)
            ->filter(fn (array $tier): bool => ! empty($tier['minimum_quantity']) && isset($tier['unit_price']) && $tier['unit_price'] !== '')
            ->sortBy(fn (array $tier): int => (int) $tier['minimum_quantity'])
            ->values();

        foreach ($validTiers as $index => $tier) {
            $minimum = (int) $tier['minimum_quantity'];
            $nextMinimum = isset($validTiers[$index + 1]) ? (int) $validTiers[$index + 1]['minimum_quantity'] : null;

            PriceTier::query()->create([
                'product_id' => $product->id,
                'price_group' => 'retail',
                'minimum_quantity' => $minimum,
                'maximum_quantity' => $nextMinimum !== null ? $nextMinimum - 1 : null,
                'unit_price' => (float) $tier['unit_price'],
            ]);
        }
    }

    /** @return array<string, string> */
    private function parseSpecifications(string $text): array
    {
        $specifications = [];

        foreach (preg_split('/\r\n|\r|\n/', $text) ?: [] as $line) {
            [$key, $value] = array_pad(explode(':', $line, 2), 2, '');
            $key = trim($key);
            $value = trim($value);

            if ($key !== '' && $value !== '') {
                $specifications[$key] = $value;
            }
        }

        return $specifications;
    }

    /** @return Collection<int, Category> */
    private function categories(?Product $product = null): Collection
    {
        return Category::query()
            ->with('parent')
            ->where(function ($query) use ($product): void {
                $query->where('is_active', true);

                if ($product?->category_id) {
                    $query->orWhere('id', $product->category_id);
                }
            })
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    /** @return Collection<int, Manufacturer> */
    private function manufacturers(?Product $product = null): Collection
    {
        return Manufacturer::query()
            ->where(function ($query) use ($product): void {
                $query->where('is_active', true);

                if ($product?->manufacturer_id) {
                    $query->orWhere('id', $product->manufacturer_id);
                }
            })
            ->orderBy('name')
            ->get();
    }

    private function uniqueSlug(string $name): string
    {
        $baseSlug = Str::slug($name);

        if ($baseSlug === '') {
            throw ValidationException::withMessages([
                'name' => 'Tên sản phẩm cần có chữ cái hoặc chữ số để tạo đường dẫn.',
            ]);
        }

        do {
            $slug = $baseSlug.'-'.Str::lower(Str::random(8));
        } while (Product::query()->where('slug', $slug)->exists());

        return $slug;
    }
}
