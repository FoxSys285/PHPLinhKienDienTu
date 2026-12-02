<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FavoriteProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = $request->user()->favoriteProducts()
            ->where('is_active', true)
            ->with(['category', 'priceTiers'])
            ->orderByPivot('created_at', 'desc')
            ->orderByDesc('products.id')
            ->paginate(16);

        return view('account.favorites', [
            'products' => $products,
            'favoriteProductIds' => $products->getCollection()->modelKeys(),
        ]);
    }

    public function store(Request $request, Product $product): JsonResponse|RedirectResponse
    {
        abort_unless($product->is_active, 404);

        $request->user()->favoriteProducts()->syncWithoutDetaching([$product->id]);

        if ($request->expectsJson()) {
            return response()->json(['is_favorite' => true]);
        }

        return back()->with('success', 'Đã thêm sản phẩm vào yêu thích.');
    }

    public function destroy(Request $request, Product $product): JsonResponse|RedirectResponse
    {
        $request->user()->favoriteProducts()->detach($product->id);

        if ($request->expectsJson()) {
            return response()->json(['is_favorite' => false]);
        }

        return back()->with('success', 'Đã bỏ sản phẩm khỏi yêu thích.');
    }
}
