@extends('layouts.store')

@section('title', 'Đổi trả & bảo hành')

@section('content')
    <div class="policy-page policy-page--returns mx-auto max-w-7xl px-4 py-12">
        <header class="content-page-header policy-hero" data-enter>
            <div class="policy-hero-copy">
                <p class="store-kicker">Hỗ trợ sau mua hàng</p>
                <h1>Đổi trả & bảo hành</h1>
                <p>Bạn có thể gửi yêu cầu từ trang chi tiết đơn hàng trong vòng 7 ngày kể từ ngày đặt. Nhân viên sẽ kiểm tra điều kiện và phản hồi hướng xử lý.</p>
            </div>

            <div class="policy-hero-summary policy-hero-summary--period" role="group" aria-label="Thời hạn gửi yêu cầu đổi trả là 7 ngày kể từ ngày đặt">
                <span class="policy-summary-label">Thời hạn gửi yêu cầu</span>
                <div class="policy-period-value"><strong>07</strong><span>ngày</span></div>
                <span class="policy-period-note">Tính từ ngày đặt hàng</span>
            </div>
        </header>

        <div class="policy-layout">
            <aside class="policy-sidebar" aria-label="Điều hướng chính sách">
                <x-policy-navigation />
                <div class="policy-help-card">
                    <span class="policy-help-label">Hỗ trợ sau mua</span>
                    <p>Cần kiểm tra điều kiện của một linh kiện cụ thể?</p>
                    <a href="{{ route('pages.contact') }}" class="policy-help-link">Gửi yêu cầu hỗ trợ <span aria-hidden="true">↗</span></a>
                </div>
            </aside>

            <article class="policy-content">
                <section class="policy-section">
                    <div class="policy-section-heading">
                        <span class="policy-section-number">01</span>
                        <h2>Cách gửi yêu cầu</h2>
                    </div>
                    <ol class="policy-steps">
                        <li>
                            <span class="policy-step-number">01</span>
                            <div>
                                <h3>Mở đơn hàng đã hoàn tất</h3>
                                <p>Đăng nhập và mở đơn hàng đã hoàn tất để bắt đầu yêu cầu.</p>
                            </div>
                        </li>
                        <li>
                            <span class="policy-step-number">02</span>
                            <div>
                                <h3>Mô tả tình trạng sản phẩm</h3>
                                <p>Chọn lý do, ghi rõ tình trạng và đính kèm ảnh hoặc video nếu có.</p>
                            </div>
                        </li>
                        <li>
                            <span class="policy-step-number">03</span>
                            <div>
                                <h3>Chờ xác nhận hướng xử lý</h3>
                                <p>Nhân viên sẽ phản hồi cách gửi hàng và thời gian xử lý.</p>
                            </div>
                        </li>
                    </ol>
                    <a href="{{ route('account.orders.index') }}" class="policy-inline-link">Mở danh sách đơn hàng <span aria-hidden="true">→</span></a>
                </section>

                <section class="policy-section policy-notice">
                    <div class="policy-section-heading">
                        <span class="policy-section-number">02</span>
                        <h2>Điều kiện cần lưu ý</h2>
                    </div>
                    <p>Theo chính sách BA, linh kiện đã mở niêm phong, đã hàn, đã qua sử dụng hoặc hư hỏng do ESD/sử dụng sai có thể không đủ điều kiện đổi trả, trừ trường hợp lỗi nhà sản xuất được xác minh.</p>
                    <p>Bảo hành tùy chính sách từng nhóm sản phẩm. Thời hạn và ngoại lệ cụ thể cần được cửa hàng xác nhận trước khi áp dụng chính thức.</p>
                </section>

                <section class="policy-action-card">
                    <div>
                        <span class="policy-action-eyebrow">Hỗ trợ bảo hành</span>
                        <h2>Kiểm tra điều kiện cho đúng linh kiện</h2>
                        <p>Gửi mã đơn hàng và mã linh kiện để cửa hàng kiểm tra.</p>
                    </div>
                    <a href="{{ route('pages.contact') }}" class="policy-action-link">Gửi yêu cầu hỗ trợ <span aria-hidden="true">→</span></a>
                </section>
            </article>
        </div>
    </div>
@endsection
