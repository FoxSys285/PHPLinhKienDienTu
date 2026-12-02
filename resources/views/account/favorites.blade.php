@extends('layouts.store')

@section('title', 'Sản phẩm yêu thích')

@section('content')
    <div class="catalog-page mx-auto" data-favorites-page>
        <x-account-navigation />
        <div class="catalog-heading-row">
            <div class="catalog-heading-copy">
                <div class="catalog-heading-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20.8 8.7c0 5-8.8 11-8.8 11s-8.8-6-8.8-11A4.7 4.7 0 0 1 12 6a4.7 4.7 0 0 1 8.8 2.7Z"/></svg>
                </div>
                <div>
                    <h1>Sản phẩm yêu thích</h1>
                    <p>Bạn đã lưu {{ $products->total() }} sản phẩm</p>
                </div>
            </div>
            <a href="{{ route('products.index') }}" class="catalog-filter-toggle">Tiếp tục mua sắm</a>
        </div>

        <section class="catalog-layout catalog-results-panel" aria-label="Danh sách sản phẩm yêu thích">
            @if($products->isEmpty())
                <div class="catalog-empty rounded-xl border border-dashed border-slate-300 bg-white px-5 py-14 text-center">
                    <h2 class="text-lg font-semibold text-slate-900">Bạn chưa có sản phẩm yêu thích</h2>
                    <p class="mt-2 text-sm text-slate-500">Nhấn biểu tượng trái tim trên sản phẩm để lưu vào danh sách này.</p>
                    <a href="{{ route('products.index') }}" class="mt-5 inline-flex min-h-11 items-center rounded-full bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">Khám phá sản phẩm</a>
                </div>
            @else
                <div class="catalog-product-grid">
                    @foreach($products as $product)
                        @include('partials.product-card', ['product' => $product, 'catalogListing' => true])
                    @endforeach
                </div>
                <div class="mt-6">{{ $products->links() }}</div>
            @endif
        </section>
    </div>
@endsection
