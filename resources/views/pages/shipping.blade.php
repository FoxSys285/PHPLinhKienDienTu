@extends('layouts.store')

@section('title', 'Giao hàng & thanh toán')

@section('content')
<div class="policy-page mx-auto max-w-7xl px-4 py-12">
    <header class="content-page-header" data-enter><p class="store-kicker">Thông tin mua hàng</p><h1>Giao hàng & thanh toán</h1><p>Kiểm tra phí giao hàng và phương thức thanh toán trước khi hoàn tất đơn linh kiện của bạn.</p></header>
    <div class="policy-layout">
        <x-policy-navigation />
        <article class="policy-content">
            <section><h2>Phí giao hàng</h2><p>Phí giao tiêu chuẩn hiện lấy theo cấu hình của cửa hàng và được hiển thị trước khi xác nhận đơn. Đơn đạt ngưỡng miễn phí giao hàng sẽ hiển thị rõ tại giỏ hàng và bước thanh toán.</p><p>Phí giao tiêu chuẩn: <strong>{{ number_format(config('store.standard_shipping_fee'), 0, ',', '.') }}₫</strong>. Miễn phí từ <strong>{{ number_format(config('store.free_shipping_threshold'), 0, ',', '.') }}₫</strong>.</p></section>
            <section><h2>Phương thức thanh toán</h2><p>Thanh toán khi nhận hàng (COD) sau khi nhân viên xác nhận.</p><p>Với thanh toán trực tuyến, làm theo hướng dẫn được hiển thị tại bước thanh toán. Các phương thức khả dụng được hiển thị trước khi bạn xác nhận đặt hàng.</p></section>
            <section><h2>Đóng gói linh kiện</h2><p>Linh kiện nhạy tĩnh điện được đóng gói bảo vệ ESD. Các mặt hàng có hạn chế vận chuyển cần được xác nhận với đơn vị vận chuyển trước khi gửi.</p></section>
            <section><h2>Cần hỗ trợ đơn hàng?</h2><p>Xem trạng thái tại <a href="{{ route('account.orders.index') }}">đơn hàng của tôi</a> hoặc <a href="{{ route('pages.contact') }}">liên hệ cửa hàng</a> khi cần hỗ trợ giao nhận.</p></section>
        </article>
    </div>
</div>
@endsection
