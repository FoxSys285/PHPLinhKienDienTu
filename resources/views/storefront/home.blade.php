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

    <section class="home-section" data-guide-target="featured-categories" aria-labelledby="category-heading">
        <div class="store-section-heading"><div><p class="store-kicker">Bắt đầu từ danh mục</p><h2 id="category-heading">Bạn đang tìm linh kiện gì?</h2></div><a class="store-section-link" href="{{ route('products.index') }}">Tất cả sản phẩm <span aria-hidden="true">↗</span></a></div>
        <div class="home-category-grid">
            @foreach($categories as $category)
                <a href="{{ route('categories.show', $category) }}" class="home-category-tile"><span class="home-category-symbol"><x-category-icon :slug="$category->slug" size="size-8" /></span><span>{{ $category->name }}</span><span class="home-category-arrow" aria-hidden="true">↗</span></a>
            @endforeach
        </div>
    </section>

    <section id="featured-products" class="home-section" aria-labelledby="featured-heading">
        <div class="store-section-heading"><div><p class="store-kicker">Dành cho dự án tiếp theo</p><h2 id="featured-heading">Linh kiện mới lên kệ</h2></div><a class="store-section-link" href="{{ route('products.index') }}">Xem cửa hàng <span aria-hidden="true">↗</span></a></div>
        <div class="store-product-grid">
            @forelse($featuredProducts as $product)
                @include('partials.product-card', ['product' => $product])
            @empty
                <div class="store-empty-state"><h3>Sản phẩm đang được cập nhật</h3><p>Liên hệ cửa hàng nếu bạn đang cần tìm một mã linh kiện cụ thể.</p><a href="{{ route('pages.contact') }}" class="store-button">Liên hệ cửa hàng <span aria-hidden="true">↗</span></a></div>
            @endforelse
        </div>
    </section>

</div>
@endsection
