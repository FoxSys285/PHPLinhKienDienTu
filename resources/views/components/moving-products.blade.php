@props(['products'])

@if($products->isNotEmpty())
<section class="moving-products" data-moving-products aria-labelledby="moving-products-heading">
    <div class="moving-products-heading">
        <div class="moving-products-title"><span class="store-status-dot" aria-hidden="true"></span><h2 id="moving-products-heading">Linh kiện cho dự án của bạn</h2></div>
        <div class="flex items-center gap-3">
            <a href="{{ route('products.index') }}">Xem tất cả <span aria-hidden="true">↗</span></a>
        </div>
    </div>
    <div class="moving-products-viewport" data-marquee-viewport>
        <div class="moving-products-track" data-marquee-track>
            <div class="moving-products-group" data-marquee-group>
                @foreach($products as $product)
                    @php($available = $product->availableStock())
                    <article class="moving-product">
                        <a href="{{ route('products.show', $product) }}" class="moving-product-link">
                            <span class="moving-product-category">{{ $product->category?->name ?? 'Linh kiện khác' }}</span>
                            <span class="moving-product-image">
                                <img src="{{ $product->image_url }}" alt="" data-product-image width="420" height="260" loading="lazy" decoding="async">
                                <span data-product-image-fallback hidden>Ảnh đang cập nhật</span>
                            </span>
                            <span class="moving-product-name">{{ $product->name }}</span>
                        </a>
                        <div class="moving-product-footer">
                            <strong class="moving-product-price">{{ number_format($product->priceFor((int) $product->moq), 0, ',', '.') }}₫</strong>
                            <form action="{{ route('cart.store', $product) }}" method="POST">
                                @csrf
                                <input type="hidden" name="quantity" value="{{ $product->moq }}">
                                <button type="submit" class="moving-product-cart" @disabled($available === 0 && ! $product->allow_backorder) aria-label="{{ $available === 0 && ! $product->allow_backorder ? 'Tạm hết hàng: ' : 'Thêm vào giỏ: ' }}{{ $product->name }}">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 4h2l2.2 11.1a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.6L20 9H6"/><circle cx="10" cy="20" r="1"/><circle cx="18" cy="20" r="1"/></svg>
                                </button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
    <div class="moving-products-progress" data-marquee-progress aria-hidden="true">
        <span data-marquee-indicator data-active="true"></span>
        <span data-marquee-indicator></span>
        <span data-marquee-indicator></span>
        <span data-marquee-indicator></span>
        <span data-marquee-indicator></span>
    </div>
</section>
@endif
