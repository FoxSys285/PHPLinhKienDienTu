@extends('layouts.admin')

@section('title', 'Nhà cung cấp')

@section('content')
    <div class="mx-auto max-w-screen-2xl space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[.18em] text-violet-700">Quản lý danh mục nhà cung cấp</p>
                <h1 class="mt-2 text-3xl font-black tracking-tight text-[#172554]">Nhà cung cấp</h1>
                <p class="mt-2 max-w-2xl text-sm text-slate-600">Quản lý nhà cung cấp và những sản phẩm được nhà cung cấp hỗ trợ.</p>
            </div>
            <a href="{{ route('admin.manufacturers.create') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl bg-[#172554] px-4 py-2.5 text-sm font-bold text-white transition hover:bg-blue-900">＋ Thêm nhà cung cấp</a>
        </div>

        <section class="overflow-hidden rounded-2xl border border-white/80 bg-white/85 shadow-sm">
            <form method="GET" action="{{ route('admin.manufacturers.index') }}" class="grid gap-3 border-b border-slate-100 p-4 sm:grid-cols-[minmax(0,1fr)_12rem_auto_auto] sm:items-end">
                <label class="grid gap-1.5 text-xs font-semibold text-slate-600">
                    Tìm nhà cung cấp
                    <input name="q" value="{{ request('q') }}" placeholder="Tên hoặc mô tả" class="min-h-11 rounded-xl border-slate-200 px-3 py-2.5 text-sm font-normal">
                </label>
                <label class="grid gap-1.5 text-xs font-semibold text-slate-600">
                    Trạng thái
                    <select name="status" class="min-h-11 rounded-xl border-slate-200 px-3 py-2.5 text-sm font-normal">
                        <option value="">Tất cả</option>
                        <option value="active" @selected(request('status') === 'active')>Đang hoạt động</option>
                        <option value="inactive" @selected(request('status') === 'inactive')>Ngừng hoạt động</option>
                    </select>
                </label>
                <button class="min-h-11 rounded-xl bg-blue-700 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-blue-800">Lọc nhà cung cấp</button>
                @if (request()->filled('q') || request()->filled('status'))
                    <a href="{{ route('admin.manufacturers.index') }}" class="inline-flex min-h-11 items-center justify-center px-3 text-sm font-semibold text-slate-500 hover:text-blue-700">Đặt lại</a>
                @endif
            </form>

            <div class="flex flex-wrap items-center justify-between gap-2 px-4 py-3 text-xs text-slate-500 sm:px-6">
                <span>{{ number_format($manufacturers->total()) }} nhà cung cấp</span>
                <span>Trang {{ $manufacturers->currentPage() }} / {{ max(1, $manufacturers->lastPage()) }}</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[780px] text-left text-sm">
                    <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wide text-slate-500">
                        <tr>
                            <th scope="col" class="px-5 py-3">Nhà cung cấp</th>
                            <th scope="col" class="px-5 py-3">Sản phẩm</th>
                            <th scope="col" class="px-5 py-3">Trạng thái</th>
                            <th scope="col" class="px-5 py-3 text-right">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($manufacturers as $manufacturer)
                            <tr class="align-top hover:bg-blue-50/30">
                                <td class="max-w-xl px-5 py-4">
                                    <strong class="block text-sm font-bold text-[#172554]">{{ $manufacturer->name }}</strong>
                                    @if ($manufacturer->description)
                                        <span class="mt-1 block text-xs text-slate-500">{{ $manufacturer->description }}</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-slate-700">{{ number_format($manufacturer->products_count) }} sản phẩm</td>
                                <td class="px-5 py-4">
                                    <span @class([
                                        'inline-flex rounded-full px-2.5 py-1 text-[10px] font-bold',
                                        'bg-emerald-50 text-emerald-700' => $manufacturer->is_active,
                                        'bg-slate-100 text-slate-600' => ! $manufacturer->is_active,
                                    ])>{{ $manufacturer->is_active ? 'Đang hoạt động' : 'Ngừng hoạt động' }}</span>
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <div class="flex flex-wrap items-center justify-end gap-1">
                                        <a href="{{ route('admin.manufacturers.edit', $manufacturer) }}" class="inline-flex min-h-9 items-center rounded-lg px-3 py-2 text-xs font-bold text-blue-700 transition hover:bg-blue-50">Sửa</a>
                                        <form method="POST" action="{{ route('admin.manufacturers.destroy', $manufacturer) }}" onsubmit="return confirm('Xóa nhà cung cấp này?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" @disabled($manufacturer->products_count > 0) title="{{ $manufacturer->products_count > 0 ? 'Gỡ các sản phẩm trước khi xóa' : 'Xóa nhà cung cấp' }}" class="inline-flex min-h-9 items-center rounded-lg px-3 py-2 text-xs font-bold text-rose-700 transition hover:bg-rose-50 disabled:cursor-not-allowed disabled:opacity-40">Xóa</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-16 text-center">
                                    <strong class="block text-sm text-[#172554]">Chưa có nhà cung cấp phù hợp</strong>
                                    <p class="mt-1 text-xs text-slate-500">Thử bộ lọc khác hoặc thêm nhà cung cấp mới.</p>
                                    <a href="{{ route('admin.manufacturers.create') }}" class="mt-4 inline-flex min-h-10 items-center rounded-xl bg-blue-700 px-4 py-2 text-xs font-bold text-white hover:bg-blue-800">＋ Thêm nhà cung cấp</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-100 p-4 sm:px-6">{{ $manufacturers->links() }}</div>
        </section>
    </div>
@endsection
