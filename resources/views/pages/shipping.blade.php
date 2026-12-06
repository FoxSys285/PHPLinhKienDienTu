@extends('layouts.store')

@section('title', 'Giao hàng & thanh toán')

@section('content')
    <div class="policy-page policy-page--shipping mx-auto max-w-7xl px-4 py-12">
        <header class="content-page-header policy-hero" data-enter>
            <div class="policy-hero-copy">
                <p class="store-kicker">Thông tin mua hàng</p>
                <h1>Giao hàng & thanh toán</h1>
                <p>Kiểm tra phí giao hàng và phương thức thanh toán trước khi hoàn tất đơn linh kiện của bạn.</p>
            </div>

            <div class="policy-hero-summary policy-hero-summary--shipping" role="group" aria-label="Thông tin phí giao hàng">
                <div class="policy-rate-block">
                    <span class="policy-summary-label">Phí giao tiêu chuẩn</span>
                    <strong class="policy-rate-amount">{{ number_format(config('store.standard_shipping_fee'), 0, ',', '.') }}₫</strong>
                </div>
                <div class="policy-rate-divider" aria-hidden="true"></div>
                <div class="policy-rate-block policy-rate-block--free">
                    <span class="policy-summary-label">Miễn phí giao tiêu chuẩn từ</span>
                    <strong>{{ number_format(config('store.free_shipping_threshold'), 0, ',', '.') }}₫</strong>
                </div>
            </div>
        </header>

        <div class="policy-layout">
            <aside class="policy-sidebar" aria-label="Điều hướng chính sách">
                <x-policy-navigation />
                <div class="policy-help-card">
                    <span class="policy-help-label">Hỗ trợ mua hàng</span>
                    <p>Cần trợ giúp về giao nhận hoặc thanh toán?</p>
                    <a href="{{ route('pages.contact') }}" class="policy-help-link">Liên hệ cửa hàng <span aria-hidden="true">↗</span></a>
                </div>
            </aside>

            <article class="policy-content">
                <section class="policy-section">
                    <div class="policy-section-heading">
                        <span class="policy-section-number">01</span>
                        <h2>Phí giao hàng được tính như thế nào?</h2>
                    </div>
                    <p>Phí giao tiêu chuẩn được tính theo cấu hình của cửa hàng. Mức phí áp dụng cho đơn hàng sẽ hiển thị tại giỏ hàng và bước thanh toán trước khi bạn xác nhận.</p>
                </section>

                <section class="policy-section">
                    <div class="policy-section-heading">
                        <span class="policy-section-number">02</span>
                        <h2>Phương thức thanh toán</h2>
                    </div>
                    <div class="policy-detail-grid">
                        <div class="policy-detail-card">
                            <span class="policy-detail-label">COD</span>
                            <h3>Thanh toán khi nhận hàng</h3>
                            <p>Thanh toán sau khi nhân viên xác nhận đơn hàng.</p>
                        </div>
                        <div class="policy-detail-card">
                            <span class="policy-detail-label">Trực tuyến</span>
                            <h3>Thanh toán theo hướng dẫn</h3>
                            <p>Thực hiện theo hướng dẫn ở bước thanh toán. Phương thức khả dụng sẽ được hiển thị trước khi bạn xác nhận đặt hàng.</p>
                        </div>
                    </div>
                </section>

                <section class="policy-section policy-section--packaging">
                    <div class="policy-section-heading">
                        <span class="policy-section-number">03</span>
                        <h2>Đóng gói linh kiện</h2>
                    </div>
                    <p>Linh kiện nhạy tĩnh điện được đóng gói bảo vệ ESD. Các mặt hàng có hạn chế vận chuyển cần được xác nhận với đơn vị vận chuyển trước khi gửi.</p>
                </section>

                <section class="policy-action-card">
                    <div>
                        <span class="policy-action-eyebrow">Theo dõi đơn hàng</span>
                        <h2>Cần kiểm tra tình trạng giao nhận?</h2>
                        <p>Mở danh sách đơn hàng để xem cập nhật mới nhất.</p>
                    </div>
                    <a href="{{ route('account.orders.index') }}" class="policy-action-link">Đến đơn hàng của tôi <span aria-hidden="true">→</span></a>
                </section>
            </article>
        </div>
    </div>
@endsection
