@extends('layouts.admin')

@section('title', 'Quản lý danh mục')

@section('content')
    <div class="mx-auto max-w-screen-2xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[.18em] text-blue-700">Danh mục sản phẩm</p>
                <h1 class="mt-2 text-3xl font-black tracking-tight text-[#172554]">Quản lý danh mục</h1>
                <p class="mt-2 max-w-2xl text-sm text-slate-600">Tìm kiếm, sắp xếp và quản lý trạng thái danh mục. Danh mục có sản phẩm hoặc danh mục con cần được chuyển dữ liệu trước khi xóa.</p>
            </div>
            <a href="{{ route('admin.categories.create') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl bg-[#172554] px-4 py-2.5 text-sm font-bold text-white transition hover:bg-blue-900">＋ Thêm danh mục</a>
        </div>

        <section class="overflow-hidden rounded-2xl border border-white/80 bg-white/85 shadow-sm">
            <form method="GET" action="{{ route('admin.categories.index') }}" class="grid gap-3 border-b border-slate-100 p-4 sm:grid-cols-[minmax(0,1fr)_12rem_auto_auto] sm:items-end">
                <label class="grid gap-1.5 text-xs font-semibold text-slate-600">
                    Tìm danh mục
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
                <button class="min-h-11 rounded-xl bg-blue-700 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-blue-800">Lọc danh mục</button>
                @if (request()->filled('q') || request()->filled('status'))
                    <a href="{{ route('admin.categories.index') }}" class="inline-flex min-h-11 items-center justify-center px-3 text-sm font-semibold text-slate-500 hover:text-blue-700">Đặt lại</a>
                @endif
            </form>

            <div class="flex flex-wrap items-center justify-between gap-2 px-4 py-3 text-xs text-slate-500 sm:px-6">
                <span>{{ number_format($categories->total()) }} danh mục</span>
                <span>Trang {{ $categories->currentPage() }} / {{ max(1, $categories->lastPage()) }}</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[850px] text-left text-sm">
                    <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wide text-slate-500">
                        <tr>
                            <th scope="col" class="px-5 py-3">Danh mục</th>
                            <th scope="col" class="px-5 py-3">Danh mục cha</th>
                            <th scope="col" class="px-5 py-3">Sản phẩm</th>
                            <th scope="col" class="px-5 py-3">Danh mục con</th>
                            <th scope="col" class="px-5 py-3">Trạng thái</th>
                            <th scope="col" class="px-5 py-3 text-right">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($categories as $category)
                            <tr class="align-top hover:bg-blue-50/30">
                                <td class="max-w-sm px-5 py-4">
                                    <div class="flex items-start gap-3">
                                        <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-violet-50 text-violet-700">
                                            <x-category-icon :slug="$category->slug" :icon="$category->icon" size="size-5" />
                                        </span>
                                        <div class="min-w-0">
                                            <strong class="block text-sm font-bold text-[#172554]">{{ $category->name }}</strong>
                                            @if ($category->description)
                                                <span class="mt-1 line-clamp-2 block text-xs text-slate-500">{{ $category->description }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4 text-slate-600">{{ $category->parent?->name ?? '—' }}</td>
                                <td class="px-5 py-4 tabular-nums text-slate-700">{{ number_format($category->products_count) }}</td>
                                <td class="px-5 py-4 tabular-nums text-slate-700">{{ number_format($category->children_count) }}</td>
                                <td class="px-5 py-4">
                                    <span @class([
                                        'inline-flex rounded-full px-2.5 py-1 text-[10px] font-bold',
                                        'bg-emerald-50 text-emerald-700' => $category->is_active,
                                        'bg-slate-100 text-slate-600' => ! $category->is_active,
                                    ])>{{ $category->is_active ? 'Đang hoạt động' : 'Ngừng hoạt động' }}</span>
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <div class="flex flex-wrap items-center justify-end gap-1">
                                        <a href="{{ route('admin.categories.edit', $category) }}" class="inline-flex min-h-9 items-center rounded-lg px-3 py-2 text-xs font-bold text-blue-700 transition hover:bg-blue-50">Sửa</a>
                                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Xóa danh mục này?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex min-h-9 items-center rounded-lg px-3 py-2 text-xs font-bold text-rose-700 transition hover:bg-rose-50">Xóa</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-16 text-center">
                                    <strong class="block text-sm text-[#172554]">Chưa có danh mục phù hợp</strong>
                                    <p class="mt-1 text-xs text-slate-500">Thử bộ lọc khác hoặc tạo danh mục mới.</p>
                                    <a href="{{ route('admin.categories.create') }}" class="mt-4 inline-flex min-h-10 items-center rounded-xl bg-blue-700 px-4 py-2 text-xs font-bold text-white hover:bg-blue-800">＋ Thêm danh mục</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-100 p-4 sm:px-6">{{ $categories->links() }}</div>
        </section>
    </div>
@endsection
