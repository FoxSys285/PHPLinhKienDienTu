@extends('layouts.store')

@section('title', 'Đổi trả & bảo hành')

@section('content')
<div class="policy-page mx-auto max-w-7xl px-4 py-12">
    <header class="content-page-header" data-enter><p class="store-kicker">Hỗ trợ sau mua hàng</p><h1>Đổi trả & bảo hành</h1><p>Bạn có thể gửi yêu cầu từ trang chi tiết đơn hàng trong vòng 7 ngày kể từ ngày đặt. Nhân viên sẽ kiểm tra điều kiện và phản hồi hướng xử lý.</p></header>
    <div class="policy-layout">
        <x-policy-navigation />
        <article class="policy-content">
            <section><h2>Cách gửi yêu cầu</h2><ol><li>Đăng nhập và mở đơn hàng đã hoàn tất.</li><li>Chọn lý do, gửi mô tả và ảnh/video minh chứng nếu có.</li><li>Chờ nhân viên xác nhận hướng gửi hàng và thời gian xử lý.</li></ol><p><a href="{{ route('account.orders.index') }}">Mở danh sách đơn hàng →</a></p></section>
            <section class="policy-notice"><h2>Điều kiện cần lưu ý</h2><p>Theo chính sách BA, linh kiện đã mở niêm phong, đã hàn, đã qua sử dụng hoặc hư hỏng do ESD/sử dụng sai có thể không đủ điều kiện đổi trả, trừ trường hợp lỗi nhà sản xuất được xác minh. Bảo hành tùy chính sách từng nhóm sản phẩm.</p><p>Thời hạn và ngoại lệ cụ thể cần được cửa hàng xác nhận trước khi áp dụng chính thức.</p></section>
            <section><h2>Cần kiểm tra điều kiện bảo hành?</h2><p><a href="{{ route('pages.contact') }}">Gửi yêu cầu hỗ trợ</a> kèm mã đơn hàng và mã linh kiện để cửa hàng kiểm tra.</p></section>
        </article>
    </div>
</div>
@endsection
