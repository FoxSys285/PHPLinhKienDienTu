@extends('layouts.store')

@section('title', 'Chính sách bảo vệ dữ liệu')

@section('content')
<div class="policy-page mx-auto max-w-7xl px-4 py-12">
    <header class="content-page-header" data-enter><p class="store-kicker">Thông tin & quyền riêng tư</p><h1>Chính sách bảo vệ dữ liệu</h1><p>Thông tin về dữ liệu cần thiết cho hoạt động đặt hàng, thanh toán và hỗ trợ sau mua hàng.</p></header>
    <div class="policy-layout">
        <x-policy-navigation />
        <article class="policy-content">
            <section><h2>Dữ liệu được sử dụng</h2><p>Tên, email, số điện thoại, địa chỉ giao hàng và thông tin hóa đơn được dùng để xử lý đơn, hỗ trợ sau bán và liên hệ về giao dịch.</p></section>
            <section><h2>Thanh toán & dịch vụ liên quan</h2><p>Thông tin thanh toán trực tuyến cần được xử lý bởi nhà cung cấp thanh toán. Ứng dụng này không yêu cầu lưu số thẻ thanh toán. Thông tin cần thiết cho giao hàng có thể được chia sẻ với đơn vị vận chuyển khi cửa hàng bật tích hợp.</p></section>
            <section><h2>Yêu cầu chỉnh sửa dữ liệu</h2><p>Bạn có thể cập nhật thông tin hồ sơ sau khi đăng nhập hoặc gửi yêu cầu hỗ trợ. Cửa hàng cần cấu hình đầu mối tiếp nhận yêu cầu dữ liệu và chính sách lưu trữ trước khi đưa website vào hoạt động.</p><p><a href="{{ route('account.profile.edit') }}">Cập nhật hồ sơ</a> hoặc <a href="{{ route('pages.contact') }}">gửi yêu cầu về dữ liệu</a>.</p></section>
            <section class="policy-notice"><h2>Phạm vi chính sách</h2><p>Nội dung này mô tả dữ liệu cần thiết cho hoạt động đặt hàng. Cửa hàng cần rà soát và bổ sung thông tin pháp nhân, mục đích xử lý và thời hạn lưu trữ trước khi vận hành chính thức.</p></section>
        </article>
    </div>
</div>
@endsection
