@extends('layouts.store')

@section('title', ($voucher ? 'Sản phẩm áp dụng '.$voucher->code.' — ' : ($category?->name ? $category->name.' — ' : '')).'Linh kiện điện tử')

@section('content')
<div class="catalog-page mx-auto px-4 pt-5 sm:px-6 xl:px-9">
    @if ($voucher)
        @php
            $voucherRemovalQuery = request()->except('voucher', 'page', 'category');
            $voucherRemovalUrl = ($category ? route('categories.show', $category) : route('products.index')).($voucherRemovalQuery ? '?'.http_build_query($voucherRemovalQuery) : '');
        @endphp
        <section aria-labelledby="voucher-filter-title" class="rounded-2xl border border-blue-200 bg-gradient-to-r from-blue-50 via-white to-cyan-50 p-5 shadow-sm sm:p-6">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div class="min-w-0">
                    <p class="text-[10px] font-extrabold uppercase tracking-wider text-blue-600">Đang lọc theo voucher</p>
                    <h2 id="voucher-filter-title" class="mt-2 text-lg font-extrabold text-[#142747]">{{ $voucher->title }}</h2>
                    <div class="mt-3 flex flex-wrap items-center gap-2 text-xs">
                        <span class="break-all rounded-lg bg-blue-600 px-3 py-1.5 font-mono font-extrabold text-white">{{ $voucher->code }}</span>
                        <span class="font-bold text-blue-700">Giảm {{ $voucher->discount_label }}</span>
                        <span class="text-slate-500">· Mua từ {{ number_format($voucher->minimum_purchase, 0, ',', '.') }}₫ sản phẩm áp dụng</span>
                        @if ($voucher->maximum_discount)<span class="text-slate-500">· Giảm tối đa {{ number_format($voucher->maximum_discount, 0, ',', '.') }}₫</span>@endif
                    </div>
                    <p class="mt-3 text-xs leading-6 text-slate-500">{{ empty($voucher->category_slugs) ? 'Voucher áp dụng toàn cửa hàng.' : 'Danh sách chỉ hiển thị sản phẩm thuộc các danh mục áp dụng voucher này.' }} Điều kiện giá trị mua được kiểm tra khi thanh toán.</p>
                </div>
                <div class="flex flex-wrap items-center gap-3 text-xs font-bold">
                    <a href="{{ route('promotions.show', $voucher->slug) }}" class="rounded-full border border-blue-200 bg-white px-4 py-2 text-blue-700 hover:bg-blue-50">Chi tiết ưu đãi</a>
                    <a href="{{ $voucherRemovalUrl }}" class="rounded-full px-3 py-2 text-slate-500 hover:bg-white hover:text-blue-700">Bỏ lọc voucher ×</a>
                </div>
            </div>
        </section>
    @endif

    <div class="catalog-heading-row @if($voucher) catalog-heading-row--with-voucher @endif">
        <div class="catalog-heading-copy">
            <div class="catalog-heading-icon" aria-hidden="true">
                <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="14" y="14" width="20" height="20" rx="3"/><path d="M20 20h8v8h-8zM19 4v7m10-7v7M19 37v7m10-7v7M4 19h7m-7 10h7m26-10h7m-7 10h7M11 11l5 5m16 16 5 5m0-26-5 5m-16 16-5 5"/></svg>
            </div>
            <div>
                <h1>{{ $category?->name ?? 'Linh kiện điện tử' }}</h1>
                <p>Tìm thấy {{ $products->total() }} sản phẩm @if($term)<span>phù hợp với “{{ $term }}”</span>@endif</p>
            </div>
        </div>

        <div class="catalog-heading-actions">
            <button type="button" data-catalog-filter-toggle aria-expanded="true" aria-controls="catalog-filter-panel" class="catalog-filter-toggle">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 5h16l-6.2 7.1V19l-3.6-1.8v-5.1z"/></svg>
                <span>Bộ lọc</span>
            </button>
            <form method="GET" class="catalog-sort-form">
                @foreach(request()->except('sort', 'page') as $key => $value)
                    @if(is_array($value))
                        @foreach($value as $nestedKey => $nestedValue)<input type="hidden" name="{{ $key }}[{{ $nestedKey }}]" value="{{ $nestedValue }}">@endforeach
                    @else
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endif
                @endforeach
                <label for="sort"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M7 4v16m0-16 4 4m-4-4L3 8m14 12V4m0 16-4-4m4 4 4-4"/></svg><span>Sắp xếp:</span></label>
                <select id="sort" name="sort" onchange="this.form.submit()">
                    <option value="">Mặc định</option>
                    <option value="price_asc" @selected(request('sort') === 'price_asc')>Giá tăng dần</option>
                    <option value="price_desc" @selected(request('sort') === 'price_desc')>Giá giảm dần</option>
                    <option value="name" @selected(request('sort') === 'name')>Tên A–Z</option>
                </select>
                <svg class="catalog-sort-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
            </form>
        </div>
    </div>

    @php
        $visibleCategories = $categories->take(5);
        $moreCategories = $categories->skip(5);
    @endphp
    <nav class="catalog-category-navigation" aria-label="Chọn danh mục sản phẩm">
        <a class="catalog-category-all" href="{{ route('products.index') }}" @if(! $category) aria-current="page" @endif>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
            Tất cả
        </a>
        @foreach($visibleCategories as $catalogCategory)
            <a href="{{ route('categories.show', $catalogCategory) }}" @if($category?->id === $catalogCategory->id) aria-current="page" @endif>{{ $catalogCategory->name }}</a>
        @endforeach
        @if($moreCategories->isNotEmpty())
            <details class="catalog-category-more">
                <summary @if($moreCategories->contains('id', $category?->id)) aria-current="page" @endif>Khác <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></summary>
                <div class="catalog-category-more-menu">
                    @foreach($moreCategories as $catalogCategory)
                        <a href="{{ route('categories.show', $catalogCategory) }}" @if($category?->id === $catalogCategory->id) aria-current="page" @endif>{{ $catalogCategory->name }}</a>
                    @endforeach
                </div>
            </details>
        @endif
    </nav>

    <div class="catalog-layout mt-4 grid items-start gap-3 pb-8 lg:grid-cols-[205px_minmax(0,1fr)] lg:gap-3.5">
        <aside id="catalog-filter-panel" data-catalog-filter-panel data-guide-target="catalog-filters" aria-label="Bộ lọc sản phẩm" class="catalog-filter-panel h-fit rounded-xl border border-[#e1e9f4] bg-white p-3.5 shadow-[0_2px_8px_rgba(15,35,65,.05)] sm:p-4">
            <form id="catalog-filter-form" method="GET" action="{{ $category ? route('categories.show', $category) : route('products.index') }}" class="grid gap-3">
                @if (request()->filled('sort'))
                    <input type="hidden" name="sort" value="{{ request('sort') }}">
                @endif
                <label class="grid gap-1 text-[11px] font-bold text-[#142747]">Từ khóa
                    <div class="relative"><input name="q" value="{{ request('q') }}" placeholder="Nhập tên sản phẩm..." class="w-full rounded-lg border border-[#d7e1ef] px-2.5 py-2 pr-8 text-xs font-normal text-slate-700 placeholder:text-slate-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100"><svg viewBox="0 0 24 24" class="absolute right-2.5 top-1/2 size-4 -translate-y-1/2 text-[#142747]" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 4.5 4.5"/></svg></div>
                </label>

                <label class="grid gap-1 text-[11px] font-bold text-[#142747]">Voucher ưu đãi
                    <select name="voucher" class="w-full rounded-lg border border-[#d7e1ef] bg-white px-2.5 py-2 text-xs font-normal text-slate-700 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">
                        <option value="">Tất cả sản phẩm</option>
                        @foreach ($vouchers as $availableVoucher)
                            <option value="{{ $availableVoucher->code }}" @selected($voucher?->id === $availableVoucher->id)>{{ $availableVoucher->code }} · {{ $availableVoucher->title }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="grid gap-1 text-[11px] font-bold text-[#142747]">Danh mục
                    <select onchange="if(this.value) window.location.href=this.value" class="w-full rounded-lg border border-[#d7e1ef] bg-white px-2.5 py-2 text-xs font-normal text-slate-700 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">
                        <option value="{{ route('products.index') }}{{ request()->except('page') ? '?'.http_build_query(request()->except('page')) : '' }}" @selected(! $category)>Tất cả danh mục</option>
                        @foreach($categories as $item)
                            <option value="{{ route('categories.show', $item) }}{{ request()->except('page') ? '?'.http_build_query(request()->except('page')) : '' }}" @selected($category?->id === $item->id)>{{ $item->name }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="grid gap-1 text-[11px] font-bold text-[#142747]">Nhà cung cấp
                    <select name="manufacturer_id" class="w-full rounded-lg border border-[#d7e1ef] bg-white px-2.5 py-2 text-xs font-normal text-slate-700 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">
                        <option value="">Tất cả nhà cung cấp</option>
                        @foreach($manufacturers as $manufacturer)<option value="{{ $manufacturer->id }}" @selected((string) request('manufacturer_id') === (string) $manufacturer->id)>{{ $manufacturer->name }}</option>@endforeach
                    </select>
                </label>

                <fieldset class="grid gap-1">
                    <legend class="text-[11px] font-bold text-[#142747]">Khoảng giá</legend>
                    <div class="flex items-center gap-1.5"><input type="number" name="min_price" min="0" value="{{ request('min_price') }}" placeholder="Từ" aria-label="Giá tối thiểu" class="min-w-0 w-1/2 rounded-lg border border-[#d7e1ef] px-2 py-2 text-xs"><span class="text-slate-400">–</span><input type="number" name="max_price" min="0" value="{{ request('max_price') }}" placeholder="Đến" aria-label="Giá tối đa" class="min-w-0 w-1/2 rounded-lg border border-[#d7e1ef] px-2 py-2 text-xs"></div>
                </fieldset>

                @foreach($specFilters as $specName => $options)
                    <label class="grid gap-1 text-[11px] font-bold text-[#142747]">{{ $specName }}
                        <select name="spec[{{ $specName }}]" class="w-full rounded-lg border border-[#d7e1ef] bg-white px-2.5 py-2 text-xs font-normal text-slate-700 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">
                            <option value="">Tất cả</option>
                            @foreach($options as $option)<option value="{{ $option }}" @selected(data_get(request('spec', []), $specName) === $option)>{{ $option }}</option>@endforeach
                        </select>
                    </label>
                @endforeach

                <label class="flex items-center gap-2 text-[11px] text-slate-700"><input type="checkbox" name="in_stock" value="1" @checked(request()->boolean('in_stock')) class="rounded border-slate-300 text-[#183652] focus:ring-[#183652]"> Chỉ xem hàng còn kho</label>
                <div class="grid gap-1.5 border-t border-slate-100 pt-2.5">
                    <button class="catalog-filter-submit inline-flex items-center justify-center gap-2 rounded-lg bg-[#10213d] px-3 py-2.5 text-xs font-bold text-white transition hover:bg-[#1b3c68]"><svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 4.5 4.5"/></svg>Áp dụng bộ lọc</button>
                    <a href="{{ $category ? route('categories.show', $category) : route('products.index') }}" class="py-1 text-center text-[11px] font-semibold text-slate-500 hover:text-[#183652]">↻ &nbsp;Xóa bộ lọc</a>
                </div>
            </form>
        </aside>

        <section class="catalog-results-panel min-w-0">
            @if($products->isEmpty())
                <div class="catalog-empty rounded-xl border border-dashed border-slate-300 bg-white px-5 py-14 text-center">
                    <h2 class="text-lg font-semibold text-slate-900">Chưa tìm thấy linh kiện phù hợp</h2>
                    <p class="mx-auto mt-1 max-w-md text-sm text-slate-500">Thử đổi SKU/MPN, nới khoảng giá hoặc gửi danh sách cần tìm.</p>
                    <div class="mt-5 flex justify-center gap-2"><a href="{{ route('products.index') }}" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700">Xóa bộ lọc</a><a href="{{ route('pages.contact') }}" class="rounded-lg bg-[#10213d] px-4 py-2.5 text-sm font-semibold text-white">Liên hệ hỗ trợ tìm hàng</a></div>
                </div>
            @else
                <div class="catalog-product-grid">@foreach($products as $product)@include('partials.product-card', ['product' => $product, 'catalogListing' => true])@endforeach</div>
                <div class="mt-6">{{ $products->links() }}</div>
            @endif
        </section>
    </div>
</div>
@endsection
