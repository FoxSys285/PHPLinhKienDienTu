@extends('layouts.admin')

@section('title', $category->exists ? 'Sửa danh mục' : 'Thêm danh mục')

@section('content')
    @php
        $slugForDefaultIcon = $category->slug ?? \Illuminate\Support\Str::slug(old('name', ''));
        $selectedIcon = old('icon', $category->icon ?? (isset($icons[$slugForDefaultIcon]) ? $slugForDefaultIcon : 'default'));
    @endphp

    <div class="mx-auto max-w-4xl px-4 py-8 sm:px-6 lg:px-8">
        <a href="{{ route('admin.categories.index') }}" class="text-xs font-bold text-blue-800">← Danh sách danh mục</a>
        <div class="mb-6 mt-3">
            <p class="text-xs font-bold uppercase tracking-[.18em] text-blue-700">Danh mục sản phẩm</p>
            <h1 class="mt-2 text-3xl font-black tracking-tight text-[#172554]">{{ $category->exists ? 'Cập nhật danh mục' : 'Thêm danh mục mới' }}</h1>
        </div>

        <form method="POST" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}" class="grid gap-5">
            @csrf
            @if ($category->exists)
                @method('PUT')
            @endif

            <section class="grid gap-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:grid-cols-2 sm:p-7">
                <label class="grid gap-1.5 text-xs font-semibold text-slate-600">
                    Tên danh mục
                    <input required name="name" value="{{ old('name', $category->name) }}" maxlength="255" class="min-h-11 rounded-xl border-slate-300 px-3 py-2.5 text-sm font-normal">
                    @error('name')<span role="alert" class="font-normal text-rose-700">{{ $message }}</span>@enderror
                </label>
                <fieldset class="grid gap-2 sm:col-span-2">
                    <legend class="text-xs font-semibold text-slate-600">Biểu tượng danh mục</legend>
                    <p class="text-xs font-normal text-slate-500">Biểu tượng này hiển thị tại cửa hàng và trong danh sách quản trị.</p>
                    <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">
                        @foreach ($icons as $iconKey => $iconLabel)
                            <label class="cursor-pointer">
                                <input type="radio" name="icon" value="{{ $iconKey }}" @checked($selectedIcon === $iconKey) class="peer sr-only">
                                <span class="flex min-h-[68px] items-center gap-2 rounded-xl border border-slate-200 px-3 py-2 text-xs font-medium text-slate-600 transition hover:border-violet-300 peer-checked:border-violet-500 peer-checked:bg-violet-50 peer-checked:text-violet-900 peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-violet-500">
                                    <span class="grid size-9 shrink-0 place-items-center rounded-lg bg-slate-100 text-violet-700">
                                        <x-category-icon :slug="$iconKey" :icon="$iconKey" size="size-5" />
                                    </span>
                                    <span>{{ $iconLabel }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                    @error('icon')<span role="alert" class="text-xs font-normal text-rose-700">{{ $message }}</span>@enderror
                </fieldset>
                <label class="grid gap-1.5 text-xs font-semibold text-slate-600">
                    Danh mục cha
                    <select name="parent_id" class="min-h-11 rounded-xl border-slate-300 px-3 py-2.5 text-sm font-normal">
                        <option value="">Không có danh mục cha</option>
                        @foreach ($parents as $parent)
                            <option value="{{ $parent->id }}" @selected((string) old('parent_id', $category->parent_id) === (string) $parent->id)>
                                @if ($parent->parent)
                                    {{ $parent->parent->name }} /
                                @endif
                                {{ $parent->name }}{{ $parent->is_active ? '' : ' (ngừng hoạt động)' }}
                            </option>
                        @endforeach
                    </select>
                    @error('parent_id')<span role="alert" class="font-normal text-rose-700">{{ $message }}</span>@enderror
                </label>
                <label class="grid gap-1.5 text-xs font-semibold text-slate-600">
                    Thứ tự hiển thị
                    <input required type="number" min="0" name="sort_order" value="{{ old('sort_order', $category->sort_order ?? 0) }}" class="min-h-11 rounded-xl border-slate-300 px-3 py-2.5 text-sm font-normal">
                    @error('sort_order')<span role="alert" class="font-normal text-rose-700">{{ $message }}</span>@enderror
                </label>
                <label class="grid gap-1.5 text-xs font-semibold text-slate-600 sm:col-span-2">
                    Mô tả
                    <textarea name="description" rows="4" maxlength="10000" class="rounded-xl border-slate-300 px-3 py-2.5 text-sm font-normal">{{ old('description', $category->description) }}</textarea>
                    @error('description')<span role="alert" class="font-normal text-rose-700">{{ $message }}</span>@enderror
                </label>
                <label class="flex items-center gap-2 text-sm font-semibold text-slate-700 sm:col-span-2">
                    <input type="checkbox" name="is_active" value="1" @checked(session()->hasOldInput() ? old('is_active') : ($category->is_active ?? true)) class="size-4 rounded border-slate-300 text-blue-700 focus:ring-blue-600">
                    Đang hoạt động
                </label>
            </section>

            <div class="flex flex-wrap justify-end gap-2">
                <a href="{{ route('admin.categories.index') }}" class="inline-flex min-h-11 items-center rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-50">Hủy</a>
                <button type="submit" class="min-h-11 rounded-xl bg-[#172554] px-5 py-2.5 text-sm font-bold text-white transition hover:bg-blue-900">{{ $category->exists ? 'Lưu danh mục' : 'Tạo danh mục' }}</button>
            </div>
        </form>
    </div>
@endsection
