@php
    $available = $product->availableStock();
    $isCatalogListing = $catalogListing ?? false;
    $isFavorite = in_array($product->id, $favoriteProductIds ?? [], true);
@endphp

<article data-product-card data-guide-target="product-card" class="product-card group flex h-full flex-col overflow-hidden rounded-xl border border-slate-200 bg-white transition duration-200 hover:-translate-y-0.5">
    @if($isCatalogListing)
        @auth
            <button type="button" data-product-favorite-toggle="{{ $product->id }}" data-product-name="{{ $product->name }}" data-favorite-url="{{ route('account.favorites.store', $product) }}" data-favorite-login-url="{{ route('account.favorites.index') }}" aria-label="{{ $isFavorite ? 'Bỏ '.$product->name.' khỏi yêu thích' : 'Thêm '.$product->name.' vào yêu thích' }}" aria-pressed="{{ $isFavorite ? 'true' : 'false' }}" class="product-card-favorite">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M20.8 8.7c0 5-8.8 11-8.8 11s-8.8-6-8.8-11A4.7 4.7 0 0 1 12 6a4.7 4.7 0 0 1 8.8 2.7Z"/></svg>
            </button>
        @else
            <a href="{{ route('account.favorites.index') }}" class="product-card-favorite" aria-label="Đăng nhập để yêu thích {{ $product->name }}" title="Đăng nhập để lưu sản phẩm yêu thích">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M20.8 8.7c0 5-8.8 11-8.8 11s-8.8-6-8.8-11A4.7 4.7 0 0 1 12 6a4.7 4.7 0 0 1 8.8 2.7Z"/></svg>
            </a>
        @endauth
    @endif
    <a href="{{ route('products.show', $product) }}" class="flex flex-1 flex-col">
        <div class="product-card-image relative grid aspect-square place-items-center overflow-hidden p-6">
            @if($product->image_url)
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" data-product-image loading="lazy" decoding="async" class="size-full object-contain transition duration-300 group-hover:scale-[1.03]">
                <div data-product-image-fallback hidden class="grid justify-items-center gap-3 text-slate-400"><x-category-icon :slug="$product->category?->slug ?? ''" size="size-12" /><span class="text-xs">Ảnh đang cập nhật</span></div>
            @else
                <div class="grid justify-items-center gap-3 text-slate-400"><x-category-icon :slug="$product->category?->slug ?? ''" size="size-12" /><span class="text-xs">Ảnh đang cập nhật</span></div>
            @endif
            <span class="absolute left-3 top-3 max-w-[80%] truncate rounded-full px-3 py-1.5 text-xs">{{ $product->category?->name ?? 'Linh kiện' }}</span>
        </div>
        <div class="product-card-content flex flex-1 flex-col p-4">
            <p class="product-card-sku font-mono text-xs text-slate-500">{{ $product->sku }}</p>
            <h3 class="mt-2 line-clamp-2 text-sm font-semibold leading-6">{{ $product->name }}</h3>
            <div class="product-card-price mt-auto pt-4">
                <p class="text-orange-600">{{ number_format($product->priceFor((int) $product->moq), 0, ',', '.') }}₫ <small>/ cái</small></p>
                <span class="product-card-stock {{ $available > 0 ? 'is-available' : 'is-unavailable' }}">{{ $available > 0 ? 'Còn hàng' : ($product->allow_backorder ? 'Nhận đặt trước' : 'Tạm hết hàng') }}</span>
            </div>
        </div>
    </a>
    <div class="product-card-actions">
        <form action="{{ route('cart.store', $product) }}" method="POST" data-cart-add data-product-name="{{ $product->name }}" class="{{ $isCatalogListing ? '' : 'px-4 pb-4' }}">
            @csrf
            <input type="hidden" name="quantity" value="{{ $product->moq }}">
            <button @disabled($available === 0 && ! $product->allow_backorder) aria-label="{{ $available === 0 && ! $product->allow_backorder ? 'Tạm hết hàng: ' : 'Thêm vào giỏ: ' }}{{ $product->name }}" class="inline-flex w-full items-center justify-center gap-2 rounded-full border px-3 py-2.5 text-sm font-medium disabled:cursor-not-allowed">
                @if($available > 0 || $product->allow_backorder)<svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><path d="M3 4h2l2 12h12l2-9H6"/><circle cx="9" cy="20" r="1"/><circle cx="18" cy="20" r="1"/></svg>@endif
                {{ $available === 0 && ! $product->allow_backorder ? 'Tạm hết hàng' : 'Thêm vào giỏ' }}
            </button>
            @if($product->moq > 1)<p class="product-card-moq">Tối thiểu {{ $product->moq }} cái / lần mua</p>@endif
        </form>
        @if($isCatalogListing)
            <a href="{{ route('products.show', $product) }}" class="product-card-quick-view" aria-label="Xem chi tiết: {{ $product->name }}" title="Xem chi tiết">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><path d="M2.5 12s3.3-6.5 9.5-6.5 9.5 6.5 9.5 6.5-3.3 6.5-9.5 6.5S2.5 12 2.5 12Z"/><circle cx="12" cy="12" r="3"/></svg>
            </a>
        @endif
    </div>
</article>
