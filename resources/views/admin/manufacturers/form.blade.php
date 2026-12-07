@extends('layouts.admin')

@section('title', $manufacturer->exists ? 'Sửa nhà cung cấp' : 'Thêm nhà cung cấp')

@section('content')
    @php
        $selectionWasSubmitted = old('products_submitted') === '1';
        $selectedProductIds = $selectionWasSubmitted ? old('products', []) : $selectedProductIds;
        $selectedProductIds = is_array($selectedProductIds) ? array_map('intval', $selectedProductIds) : [];
    @endphp

    <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
        <a href="{{ route('admin.manufacturers.index') }}" class="text-xs font-bold text-blue-800">← Danh sách nhà cung cấp</a>
        <div class="mb-6 mt-3">
            <p class="text-xs font-bold uppercase tracking-[.18em] text-violet-700">Nhà cung cấp</p>
            <h1 class="mt-2 text-3xl font-black tracking-tight text-[#172554]">{{ $manufacturer->exists ? 'Cập nhật nhà cung cấp' : 'Thêm nhà cung cấp' }}</h1>
        </div>

        <form method="POST" action="{{ $manufacturer->exists ? route('admin.manufacturers.update', $manufacturer) : route('admin.manufacturers.store') }}" class="grid gap-5">
            @csrf
            @if ($manufacturer->exists)
                @method('PUT')
            @endif

            <section class="grid gap-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:grid-cols-2 sm:p-7">
                <h2 class="text-lg font-bold text-slate-900 sm:col-span-2">Thông tin nhà cung cấp</h2>
                <label class="grid gap-1.5 text-xs font-semibold text-slate-600">
                    Tên nhà cung cấp
                    <input required name="name" value="{{ old('name', $manufacturer->name) }}" maxlength="255" class="min-h-11 rounded-xl border-slate-300 px-3 py-2.5 text-sm font-normal">
                    @error('name')<span role="alert" class="font-normal text-rose-700">{{ $message }}</span>@enderror
                </label>
                <label class="flex items-center gap-2 self-end pb-3 text-sm font-semibold text-slate-700">
                    <input type="checkbox" name="is_active" value="1" @checked(session()->hasOldInput() ? old('is_active') : ($manufacturer->is_active ?? true)) class="size-4 rounded border-slate-300 text-violet-700 focus:ring-violet-600">
                    Đang hoạt động
                </label>
                <label class="grid gap-1.5 text-xs font-semibold text-slate-600 sm:col-span-2">
                    Mô tả
                    <textarea name="description" rows="3" maxlength="10000" class="rounded-xl border-slate-300 px-3 py-2.5 text-sm font-normal">{{ old('description', $manufacturer->description) }}</textarea>
                    @error('description')<span role="alert" class="font-normal text-rose-700">{{ $message }}</span>@enderror
                </label>
            </section>

            <section class="grid gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Sản phẩm được nhà cung cấp này hỗ trợ</h2>
                    <p class="mt-1 text-xs leading-5 text-slate-500">Chọn sản phẩm trong danh sách. Nếu sản phẩm đang gắn với nhà cung cấp khác, lựa chọn này sẽ chuyển sản phẩm sang đây.</p>
                </div>

                <label class="grid gap-1.5 text-xs font-semibold text-slate-600">
                    Tìm sản phẩm
                    <input type="search" data-manufacturer-product-search placeholder="Tìm theo tên, SKU hoặc nhà cung cấp hiện tại" class="min-h-11 rounded-xl border-slate-200 px-3 py-2.5 text-sm font-normal">
                </label>

                <input type="hidden" name="products_submitted" value="1">
                <div class="max-h-[30rem] overflow-y-auto rounded-xl border border-slate-200" data-manufacturer-product-list>
                    @forelse ($products as $product)
                        <label data-manufacturer-product-option data-search-text="{{ \Illuminate\Support\Str::lower($product->sku.' '.$product->name.' '.($product->manufacturer?->name ?? '')) }}" class="flex cursor-pointer items-start gap-3 border-b border-slate-100 px-4 py-3 last:border-b-0 hover:bg-violet-50/50">
                            <input type="checkbox" name="products[]" value="{{ $product->id }}" @checked(in_array((int) $product->id, $selectedProductIds, true)) class="mt-1 size-4 shrink-0 rounded border-slate-300 text-violet-700 focus:ring-violet-600">
                            <span class="min-w-0 flex-1">
                                <strong class="block truncate text-xs font-bold text-slate-800">{{ $product->name }}</strong>
                                <span class="mt-1 block font-mono text-[10px] text-slate-500">{{ $product->sku }}</span>
                                @if ($product->manufacturer_id && $product->manufacturer_id !== $manufacturer->id)
                                    <span class="mt-1 block text-[10px] text-amber-700">Hiện đang gắn với {{ $product->manufacturer?->name }}</span>
                                @elseif ($product->manufacturer_id === $manufacturer->id)
                                    <span class="mt-1 block text-[10px] text-emerald-700">Đang thuộc nhà cung cấp này</span>
                                @endif
                            </span>
                        </label>
                    @empty
                        <p class="px-4 py-8 text-center text-xs text-slate-500">Chưa có sản phẩm. Hãy tạo sản phẩm trước rồi quay lại chọn tại đây.</p>
                    @endforelse
                    <p data-manufacturer-products-empty hidden class="px-4 py-8 text-center text-xs text-slate-500">Không tìm thấy sản phẩm phù hợp.</p>
                </div>
                @error('products')<span role="alert" class="text-xs text-rose-700">{{ $message }}</span>@enderror
                @error('products.0')<span role="alert" class="text-xs text-rose-700">{{ $message }}</span>@enderror
            </section>

            <div class="flex flex-wrap justify-end gap-2">
                <a href="{{ route('admin.manufacturers.index') }}" class="inline-flex min-h-11 items-center rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-50">Hủy</a>
                <button type="submit" class="min-h-11 rounded-xl bg-[#172554] px-5 py-2.5 text-sm font-bold text-white transition hover:bg-blue-900">{{ $manufacturer->exists ? 'Lưu nhà cung cấp' : 'Tạo nhà cung cấp' }}</button>
            </div>
        </form>
    </div>
@endsection
