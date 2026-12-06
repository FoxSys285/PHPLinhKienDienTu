@extends('layouts.store')

@section('title', 'Chính sách bảo vệ dữ liệu')

@section('content')
    <div class="policy-page policy-page--privacy mx-auto max-w-7xl px-4 py-12">
        <header class="content-page-header policy-hero" data-enter>
            <div class="policy-hero-copy">
                <p class="store-kicker">Thông tin & quyền riêng tư</p>
                <h1>Chính sách bảo vệ dữ liệu</h1>
                <p>Thông tin về cách dữ liệu được sử dụng khi đặt hàng, thanh toán và nhận hỗ trợ sau mua hàng.</p>
            </div>

            <div class="policy-hero-summary policy-hero-summary--flow" role="group" aria-label="Dữ liệu giao dịch được dùng để xử lý đơn hàng, hỗ trợ sau bán và liên hệ về giao dịch">
                <div class="policy-flow-source">
                    <span class="policy-summary-label">Thông tin giao dịch</span>
                    <strong>Dữ liệu đặt hàng</strong>
                </div>
                <div class="policy-flow-destinations">
                    <span><b>01</b> Xử lý đơn hàng</span>
                    <span><b>02</b> Hỗ trợ sau bán</span>
                    <span><b>03</b> Liên hệ giao dịch</span>
                </div>
            </div>
        </header>

        <div class="policy-layout">
            <aside class="policy-sidebar" aria-label="Điều hướng chính sách">
                <x-policy-navigation />
                <div class="policy-help-card">
                    <span class="policy-help-label">Quyền riêng tư</span>
                    <p>Bạn muốn cập nhật thông tin hồ sơ?</p>
                    <a href="{{ route('account.profile.edit') }}" class="policy-help-link">Cập nhật hồ sơ <span aria-hidden="true">↗</span></a>
                </div>
            </aside>

            <article class="policy-content">
                <section class="policy-section">
                    <div class="policy-section-heading">
                        <span class="policy-section-number">01</span>
                        <h2>Dữ liệu được sử dụng</h2>
                    </div>
                    <p class="policy-section-intro">Thông tin được dùng để xử lý đơn, hỗ trợ sau bán và liên hệ về giao dịch.</p>
                    <div class="policy-detail-grid">
                        <div class="policy-detail-card">
                            <span class="policy-detail-label">Liên hệ</span>
                            <h3>Thông tin khách hàng</h3>
                            <p>Tên, email và số điện thoại.</p>
                        </div>
                        <div class="policy-detail-card">
                            <span class="policy-detail-label">Giao nhận</span>
                            <h3>Thông tin đơn hàng</h3>
                            <p>Địa chỉ giao hàng và thông tin hóa đơn.</p>
                        </div>
                    </div>
                </section>

                <section class="policy-section">
                    <div class="policy-section-heading">
                        <span class="policy-section-number">02</span>
                        <h2>Thanh toán & dịch vụ liên quan</h2>
                    </div>
                    <div class="policy-detail-grid">
                        <div class="policy-detail-card">
                            <span class="policy-detail-label">Thanh toán</span>
                            <h3>Nhà cung cấp thanh toán</h3>
                            <p>Thông tin thanh toán trực tuyến được xử lý bởi nhà cung cấp thanh toán. Ứng dụng này không yêu cầu lưu số thẻ thanh toán.</p>
                        </div>
                        <div class="policy-detail-card">
                            <span class="policy-detail-label">Giao hàng</span>
                            <h3>Đơn vị vận chuyển</h3>
                            <p>Thông tin cần thiết cho giao hàng có thể được chia sẻ với đơn vị vận chuyển khi cửa hàng bật tích hợp.</p>
                        </div>
                    </div>
                </section>

                <section class="policy-section">
                    <div class="policy-section-heading">
                        <span class="policy-section-number">03</span>
                        <h2>Yêu cầu chỉnh sửa dữ liệu</h2>
                    </div>
                    <p>Bạn có thể cập nhật thông tin hồ sơ sau khi đăng nhập hoặc gửi yêu cầu hỗ trợ.</p>
                    <div class="policy-link-row">
                        <a href="{{ route('account.profile.edit') }}" class="policy-inline-link">Cập nhật hồ sơ <span aria-hidden="true">→</span></a>
                        <a href="{{ route('pages.contact') }}" class="policy-inline-link">Gửi yêu cầu về dữ liệu <span aria-hidden="true">→</span></a>
                    </div>
                    <p class="policy-section-footnote">Cửa hàng cần cấu hình đầu mối tiếp nhận yêu cầu dữ liệu và chính sách lưu trữ trước khi đưa website vào hoạt động.</p>
                </section>

                <section class="policy-section policy-notice">
                    <div class="policy-section-heading">
                        <span class="policy-section-number">04</span>
                        <h2>Phạm vi chính sách</h2>
                    </div>
                    <p>Nội dung này mô tả dữ liệu cần thiết cho hoạt động đặt hàng. Cửa hàng cần rà soát và bổ sung thông tin pháp nhân, mục đích xử lý và thời hạn lưu trữ trước khi vận hành chính thức.</p>
                </section>
            </article>
        </div>
    </div>
@endsection
