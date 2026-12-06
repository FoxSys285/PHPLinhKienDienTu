<nav class="policy-navigation" aria-label="Chính sách và hỗ trợ">
    <a href="{{ route('pages.shipping') }}" @if(request()->routeIs('pages.shipping')) aria-current="page" @endif>Giao hàng & thanh toán</a>
    <a href="{{ route('pages.returns') }}" @if(request()->routeIs('pages.returns')) aria-current="page" @endif>Đổi trả & bảo hành</a>
    <a href="{{ route('pages.privacy') }}" @if(request()->routeIs('pages.privacy')) aria-current="page" @endif>Bảo vệ dữ liệu</a>
    <a href="{{ route('pages.contact') }}">Liên hệ cửa hàng <span aria-hidden="true">↗</span></a>
</nav>
