@props(['heroPromotions' => collect()])

@php($featuredPromotions = $heroPromotions->take(4))
@php($featuredPromotion = $featuredPromotions->first())

<section {{ $attributes->merge(['class' => 'store-hero home-promotion-hero']) }} data-enter @if($featuredPromotions->count() > 1) data-promotion-carousel @endif aria-label="Ưu đãi linh kiện điện tử" aria-roledescription="băng chuyền">
    <p class="sr-only">Chương trình khuyến mãi linh kiện điện tử</p>

    <div class="home-promotion-content">
        <div class="home-promotion-copy">
            <a href="{{ route('pages.promotions') }}" class="home-promotion-maker-badge">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M20 12v9H4v-9M2 7h20v5H2zM12 7v14M12 7H7.5a2.5 2.5 0 1 1 2.4-3.2L12 7Zm0 0h4.5a2.5 2.5 0 1 0-2.4-3.2L12 7Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <span>Ưu đãi dành cho Maker</span>
                <span class="home-promotion-maker-arrow" aria-hidden="true">→</span>
            </a>

            @if ($featuredPromotion)
                <h1 class="home-promotion-title"><span><em data-home-promotion-title>{{ $featuredPromotion->title }}</em></span></h1>
                <p class="home-promotion-description" data-home-promotion-description>{{ $featuredPromotion->description }}</p>
            @else
                <h1 class="home-promotion-title"><span>Săn ưu đãi linh kiện</span><span><em>Giá tốt</em> mỗi ngày</span></h1>
                <p class="home-promotion-description">Mua linh kiện dễ dàng – Tiết kiệm hơn – Sáng tạo không giới hạn</p>
            @endif

            <ul class="home-promotion-benefits" aria-label="Lợi ích mua hàng">
                <li>
                    <svg viewBox="0 0 32 32" fill="none" aria-hidden="true"><path d="M16 3 27 7v8c0 7.2-4.6 11.7-11 14-6.4-2.3-11-6.8-11-14V7l11-4Z" fill="currentColor"/><path d="m10.5 15.8 3.5 3.5 7.5-8" stroke="white" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    <span>Chính hãng<br>100%</span>
                </li>
                <li>
                    <svg viewBox="0 0 32 32" fill="none" aria-hidden="true"><path d="M3 8h17v15H3zM20 13h5l4 5v5h-9z" fill="currentColor"/><circle cx="9" cy="24" r="3" fill="white" stroke="currentColor" stroke-width="2"/><circle cx="24" cy="24" r="3" fill="white" stroke="currentColor" stroke-width="2"/><path d="M2 12h11M1 16h9" stroke="white" stroke-width="1.8" stroke-linecap="round"/></svg>
                    <span>Giao hàng<br>nhanh chóng</span>
                </li>
                <li>
                    <svg viewBox="0 0 32 32" fill="none" aria-hidden="true"><path d="M5 17v-3a11 11 0 0 1 22 0v3" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/><path d="M5 16H3v8h6v-8H5Zm22 0h2v8h-6v-8h4Z" fill="currentColor"/><path d="M24 25c-1.4 2-4 3-8 3" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><circle cx="15" cy="28" r="1.5" fill="currentColor"/></svg>
                    <span>Hỗ trợ<br>tận tâm</span>
                </li>
            </ul>

            <div class="store-actions home-promotion-actions">
                <a href="{{ $featuredPromotions->isNotEmpty() ? route('pages.promotions') : route('products.index') }}" class="store-button store-button--light">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M3 3h2l2.2 12.2a2 2 0 0 0 2 1.7h8.2a2 2 0 0 0 1.9-1.5L21 8H6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><circle cx="10" cy="21" r="1.5" fill="currentColor"/><circle cx="18" cy="21" r="1.5" fill="currentColor"/></svg>
                    <span>Khám phá ngay</span>
                    <span aria-hidden="true">→</span>
                </a>
            </div>
        </div>

        <div class="home-promotion-stage">
            @forelse($featuredPromotions as $promotion)
                <article data-promotion-slide data-promotion-title="{{ $promotion->title }}" data-promotion-description="{{ $promotion->description }}" @if(! $loop->first) hidden inert @endif class="home-promotion-slide" role="group" aria-roledescription="trang chiếu" aria-label="{{ $loop->iteration }} / {{ $loop->count }}: {{ $promotion->title }}">
                    <div class="home-promotion-art">
                        <a href="{{ route('promotions.show', $promotion->slug) }}" class="home-promotion-art-link" aria-label="Xem chương trình {{ $promotion->title }}">
                            <img src="{{ $promotion->image_url }}" alt="Hình ảnh chương trình {{ $promotion->title }}" data-product-image width="900" height="600" @if($loop->first) fetchpriority="high" @else loading="lazy" @endif decoding="async">
                            <span data-product-image-fallback hidden class="home-promotion-art-fallback">Linh kiện cho dự án tiếp theo</span>
                        </a>

                        <div class="home-promotion-ticket" aria-label="Giảm {{ $promotion->discount_label }} cho đơn hàng từ {{ number_format($promotion->minimum_purchase, 0, ',', '.') }} đồng">
                            <span class="home-promotion-ticket-mark" aria-hidden="true">%</span>
                            <span class="home-promotion-ticket-kicker">Giảm đến</span>
                            <strong>{{ $promotion->discount_label }}</strong>
                            <span class="home-promotion-ticket-minimum">Đơn hàng từ {{ number_format($promotion->minimum_purchase, 0, ',', '.') }}₫</span>
                            @if($promotion->expires_at)
                                <span class="home-promotion-ticket-expiry">Đến {{ $promotion->expires_at->format('d/m/Y') }}</span>
                            @endif
                        </div>

                        <span class="home-promotion-art-signature" aria-hidden="true">Maker More, Save More</span>
                    </div>
                </article>
            @empty
                <article class="home-promotion-slide home-promotion-slide--empty">
                    <div class="home-promotion-art home-promotion-art--empty">
                        <img src="{{ asset('images/home-promotion-tools.webp') }}" alt="Linh kiện và dụng cụ điện tử" width="900" height="600" fetchpriority="high" decoding="async">
                        <span class="home-promotion-art-signature" aria-hidden="true">Maker More, Save More</span>
                    </div>
                </article>
            @endforelse
        </div>
    </div>

    @if($featuredPromotions->count() > 1)
        <div class="home-promotion-controls" data-promotion-carousel-controls hidden>
            <button type="button" class="home-promotion-control home-promotion-control--previous" data-promotion-previous aria-label="Chương trình trước">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m15 5-7 7 7 7" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>
            <div class="home-promotion-pagination" role="group" aria-label="Chọn chương trình khuyến mãi">
                @foreach($featuredPromotions as $promotion)
                    <button type="button" data-promotion-indicator="{{ $loop->index }}" aria-label="Xem {{ $promotion->title }}" aria-current="{{ $loop->first ? 'true' : 'false' }}"></button>
                @endforeach
            </div>
            <button type="button" class="home-promotion-control home-promotion-control--next" data-promotion-next aria-label="Chương trình tiếp theo">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m9 5 7 7-7 7" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>
        </div>
        <p class="sr-only" data-promotion-carousel-status role="status" aria-live="polite" aria-atomic="true"></p>
    @endif
</section>
