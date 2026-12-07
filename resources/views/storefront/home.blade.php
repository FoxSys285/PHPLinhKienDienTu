@extends('layouts.store')

@section('title', 'Linh Kiện — Linh kiện cho ý tưởng của bạn')

@push('meta')
<meta property="og:title" content="Linh Kiện — Linh kiện điện tử">
<meta property="og:description" content="Board phát triển, cảm biến và linh kiện điện tử. Tra cứu theo SKU, MPN và thông số kỹ thuật.">
@endpush

@section('content')
<div class="home-page wrap mx-auto max-w-7xl px-4">
    <x-store-hero :hero-promotions="$heroPromotions" />

    <x-moving-products :products="$showcaseProducts" />

    <section class="home-service-row" aria-label="Thông tin mua hàng">
        <a href="{{ route('products.index') }}"><span class="home-service-number">01</span><span><strong>Tra cứu chính xác</strong><small>Tìm theo mã và thông số</small></span><span aria-hidden="true">↗</span></a>
        <a href="{{ route('pages.shipping') }}"><span class="home-service-number">02</span><span><strong>Giao hàng toàn quốc</strong><small>Xem phí và phương thức giao</small></span><span aria-hidden="true">↗</span></a>
        <a href="{{ route('pages.returns') }}"><span class="home-service-number">03</span><span><strong>Đổi trả & bảo hành</strong><small>Chính sách rõ ràng trước khi mua</small></span><span aria-hidden="true">↗</span></a>
        <a href="{{ route('pages.contact') }}"><span class="home-service-number">04</span><span><strong>Hỗ trợ chọn linh kiện</strong><small>Gửi yêu cầu cho cửa hàng</small></span><span aria-hidden="true">↗</span></a>
    </section>

    <section id="store-information" class="home-trust" aria-labelledby="store-information-heading">
        <header class="home-trust-heading">
            <p class="store-kicker">Thông tin cửa hàng</p>
            <h2 id="store-information-heading">Mua hàng an tâm cùng Linh Kiện</h2>
            <p>Chúng tôi cam kết mang đến trải nghiệm mua sắm an toàn, minh bạch và hỗ trợ tận tâm nhất cho bạn.</p>
        </header>

        <section class="home-trust-card home-trust-about" aria-labelledby="about-store-heading">
            <div class="home-trust-illustration" aria-hidden="true">
                <svg viewBox="0 0 240 160" fill="none">
                    <ellipse cx="119" cy="143" rx="78" ry="8" fill="#DCE8F8" />
                    <path d="M77 32 112 17l35 15v29c0 24-14 43-35 54-21-11-35-30-35-54V32Z" fill="#F8FBFF" stroke="#153D70" stroke-linejoin="round" stroke-width="5" />
                    <path d="m94 63 13 13 25-29" stroke="#153D70" stroke-linecap="round" stroke-linejoin="round" stroke-width="6" />
                    <path d="M150 61h12l10 43h39l9-29h-53" stroke="#153D70" stroke-linecap="round" stroke-linejoin="round" stroke-width="5" />
                    <path d="M173 86h38m-33 0 3 13m23-13-3 13" stroke="#153D70" stroke-linecap="round" stroke-width="3" />
                    <circle cx="179" cy="116" r="7" fill="#F8FBFF" stroke="#153D70" stroke-width="5" />
                    <circle cx="205" cy="116" r="7" fill="#F8FBFF" stroke="#153D70" stroke-width="5" />
                    <path d="m168 47 3-10m10 14 9-7m-2 18 10-2" stroke="#2877CF" stroke-linecap="round" stroke-width="4" />
                </svg>
            </div>

            <div class="home-trust-about-content">
                <div class="home-trust-about-copy">
                    <p class="home-trust-label">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" aria-hidden="true"><path d="M12 3 5 6v5c0 4.4 2.8 7.8 7 10 4.2-2.2 7-5.6 7-10V6l-7-3Z"/><path d="m9 12 2 2 4-4"/></svg>
                        Về chúng tôi
                    </p>
                    <h3 id="about-store-heading">Linh Kiện — đồng hành cùng bạn trong mọi dự án</h3>
                    <div class="home-trust-about-description">
                        <p>Linh Kiện cung cấp board phát triển, cảm biến và linh kiện điện tử cho maker, sinh viên và kỹ sư.</p>
                        <p>Bạn có thể tra cứu sản phẩm theo SKU, MPN và thông số kỹ thuật.</p>
                    </div>
                </div>

                <div class="home-trust-about-footer">
                    <ul class="home-trust-lookup" aria-label="Thông tin tra cứu sản phẩm">
                        <li>SKU</li>
                        <li>MPN</li>
                        <li>Thông số</li>
                    </ul>
                    <a href="{{ route('pages.contact') }}" class="home-trust-action">
                        Liên hệ cửa hàng
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
                    </a>
                </div>
            </div>
        </section>

        <section class="home-trust-card home-trust-delivery" aria-labelledby="order-process-heading">
            <header class="home-trust-card-header">
                <div class="home-trust-title-group">
                    <span class="home-trust-header-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"><path d="M3 7h11v10H3zM14 10h4l3 3v4h-7z"/><circle cx="7" cy="19" r="1.5"/><circle cx="18" cy="19" r="1.5"/><path d="M5 10h5"/></svg>
                    </span>
                    <span>
                        <h3 id="order-process-heading">Từ lúc đặt đến khi giao</h3>
                        <p>Quy trình rõ ràng từ khi đặt hàng đến lúc bàn giao vận chuyển.</p>
                    </span>
                </div>
                <a href="{{ route('pages.shipping') }}" class="home-trust-secondary-action">
                    Xem giao hàng & thanh toán
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
                </a>
            </header>

            <ol class="home-trust-steps">
                <li>
                    <span class="home-trust-step-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"><path d="M3 4h2l2.2 11.2a2 2 0 0 0 2 1.6h8.6a2 2 0 0 0 1.9-1.4L22 9H6"/><circle cx="10" cy="20" r="1"/><circle cx="18" cy="20" r="1"/></svg></span>
                    <span class="home-trust-step-number">01</span>
                    <strong>Đặt hàng</strong>
                    <small>Gửi thông tin đơn hàng</small>
                </li>
                <li>
                    <span class="home-trust-step-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"><path d="m12 3 9 5-9 5-9-5 9-5Z"/><path d="M3 8v9l9 5 9-5V8M12 13v9m-4-17 9 5"/></svg></span>
                    <span class="home-trust-step-number">02</span>
                    <strong>Xác nhận đơn</strong>
                    <small>Cửa hàng kiểm tra thông tin</small>
                </li>
                <li>
                    <span class="home-trust-step-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"><path d="M3 7h11v10H3zM14 10h4l3 3v4h-7z"/><circle cx="7" cy="19" r="1.5"/><circle cx="18" cy="19" r="1.5"/></svg></span>
                    <span class="home-trust-step-number">03</span>
                    <strong>Chuẩn bị linh kiện</strong>
                    <small>Kiểm tra và đóng gói đơn</small>
                </li>
                <li>
                    <span class="home-trust-step-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="m8 12 2.5 2.5L16 9"/></svg></span>
                    <span class="home-trust-step-number">04</span>
                    <strong>Bàn giao vận chuyển</strong>
                    <small>Đơn vị vận chuyển tiếp nhận</small>
                </li>
            </ol>
        </section>

        <section class="home-trust-card home-trust-aftercare" aria-labelledby="returns-warranty-heading">
            <header class="home-trust-card-header">
                <div class="home-trust-title-group">
                    <span class="home-trust-header-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"><path d="M20 7v5h-5M4 17v-5h5"/><path d="M5.6 9A7 7 0 0 1 18 6l2 2M4 16l2 2a7 7 0 0 0 12.4-3"/></svg>
                    </span>
                    <span>
                        <h3 id="returns-warranty-heading">Đổi trả & bảo hành</h3>
                        <p>Chính sách rõ ràng, hỗ trợ theo từng loại linh kiện.</p>
                    </span>
                </div>
                <a href="{{ route('pages.returns') }}" class="home-trust-secondary-action">
                    Xem chi tiết chính sách
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
                </a>
            </header>

            <ul class="home-trust-benefits" aria-label="Thông tin hỗ trợ sau mua hàng">
                <li class="home-trust-benefit home-trust-benefit--period">
                    <span class="home-trust-period"><strong>07</strong><span>ngày</span></span>
                    <span class="home-trust-benefit-copy"><strong>Gửi yêu cầu đổi trả</strong><small>Với đơn hàng đã hoàn tất</small></span>
                </li>
                <li class="home-trust-benefit">
                    <span class="home-trust-benefit-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"><path d="M12 3 4.5 6v5.4c0 4.3 2.8 7.8 7.5 9.6 4.7-1.8 7.5-5.3 7.5-9.6V6L12 3Z"/><path d="m8.8 12 2.1 2.1 4.4-4.5"/></svg></span>
                    <span class="home-trust-benefit-copy"><strong>Bảo hành theo chính sách</strong><small>Điều kiện tùy từng sản phẩm</small></span>
                </li>
                <li class="home-trust-benefit">
                    <span class="home-trust-benefit-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"><path d="M4 13v-2a8 8 0 0 1 16 0v2"/><rect x="3" y="12" width="4" height="7" rx="2"/><rect x="17" y="12" width="4" height="7" rx="2"/><path d="M18 19a6 6 0 0 1-6 3h-1"/></svg></span>
                    <span class="home-trust-benefit-copy"><strong>Hỗ trợ kỹ thuật</strong><small>Tư vấn thông tin linh kiện</small></span>
                </li>
                <li class="home-trust-benefit">
                    <span class="home-trust-benefit-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18m-13 5h3"/></svg></span>
                    <span class="home-trust-benefit-copy"><strong>Thanh toán linh hoạt</strong><small>Phương thức hiện ở bước đặt hàng</small></span>
                </li>
            </ul>
            <p class="home-trust-note">Thời hạn gửi yêu cầu tính từ ngày đặt hàng; điều kiện cụ thể áp dụng theo chính sách.</p>
        </section>
    </section>

</div>
@endsection
