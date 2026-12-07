@extends('layouts.admin')

@section('title', $product->exists ? 'Sửa sản phẩm' : 'Thêm sản phẩm')

@section('content')
    <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
        <a href="{{ route('admin.products.index') }}" class="text-xs font-bold text-blue-800">← Danh sách sản phẩm</a>
        <div class="mb-6 mt-3">
            <p class="text-xs font-bold uppercase tracking-[.18em] text-blue-700">Sản phẩm</p>
            <h1 class="mt-2 text-3xl font-black tracking-tight text-[#172554]">{{ $product->exists ? 'Cập nhật sản phẩm' : 'Thêm sản phẩm mới' }}</h1>
        </div>

        @if ($errors->any())
            <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800" role="alert">
                <p class="font-bold">Vui lòng kiểm tra lại thông tin.</p>
                <ul class="mt-2 list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" enctype="multipart/form-data" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" class="grid min-w-0 gap-5">
            @csrf
            @if ($product->exists)
                @method('PUT')
            @endif

            <section class="grid min-w-0 gap-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:grid-cols-2 sm:p-7">
                <h2 class="text-lg font-bold text-slate-900 sm:col-span-2">Thông tin sản phẩm</h2>
                @if ($product->exists)
                    <div class="grid min-w-0 gap-3 rounded-xl bg-slate-50 p-4 sm:col-span-2 sm:grid-cols-2">
                        <div class="min-w-0"><span class="block text-[10px] font-bold uppercase tracking-wide text-slate-500">SKU</span><code class="mt-1 block break-all text-xs font-semibold text-slate-800">{{ $product->sku }}</code></div>
                        <div class="min-w-0"><span class="block text-[10px] font-bold uppercase tracking-wide text-slate-500">{{ ! $product->mpn ? 'MPN chưa có' : (str_starts_with($product->mpn, 'SYS-MPN-') ? 'MPN nội bộ' : 'MPN nhà sản xuất') }}</span><code class="mt-1 block break-all text-xs font-semibold text-slate-800">{{ $product->mpn ?? 'Chưa có mã' }}</code></div>
                    </div>
                @else
                    <p class="rounded-xl bg-blue-50 px-4 py-3 text-xs leading-5 text-blue-900 sm:col-span-2">SKU và MPN nội bộ sẽ được hệ thống tự tạo sau khi lưu sản phẩm.</p>
                @endif

                <label class="grid min-w-0 gap-1.5 text-xs font-semibold text-slate-600">
                    Tên sản phẩm
                    <input required name="name" value="{{ old('name', $product->name) }}" maxlength="255" class="h-11 min-h-0 w-full min-w-0 rounded-xl border-slate-300 px-3 py-2.5 text-sm font-normal">
                    @error('name')<span role="alert" class="font-normal text-rose-700">{{ $message }}</span>@enderror
                </label>

                <label class="grid min-w-0 gap-1.5 text-xs font-semibold text-slate-600">
                    Danh mục
                    <select required name="category_id" class="h-11 min-h-0 w-full min-w-0 rounded-xl border-slate-300 px-3 py-2.5 text-sm font-normal">
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) old('category_id', $product->category_id) === (string) $category->id)>{{ $category->name }}@unless ($category->is_active) (ngừng hoạt động)@endunless</option>
                        @endforeach
                    </select>
                    @error('category_id')<span role="alert" class="font-normal text-rose-700">{{ $message }}</span>@enderror
                </label>

                <label class="grid min-w-0 gap-1.5 text-xs font-semibold text-slate-600">
                    Nhà cung cấp
                    <select name="manufacturer_id" class="h-11 min-h-0 w-full min-w-0 rounded-xl border-slate-300 px-3 py-2.5 text-sm font-normal">
                        <option value="">Chưa xác định</option>
                        @foreach ($manufacturers as $manufacturer)
                            <option value="{{ $manufacturer->id }}" @selected((string) old('manufacturer_id', $product->manufacturer_id) === (string) $manufacturer->id)>{{ $manufacturer->name }}@unless ($manufacturer->is_active) (ngừng hoạt động)@endunless</option>
                        @endforeach
                    </select>
                    @error('manufacturer_id')<span role="alert" class="font-normal text-rose-700">{{ $message }}</span>@enderror
                    @if (auth()->user()?->role === 'admin')
                        <a href="{{ route('admin.manufacturers.index') }}" class="w-fit font-normal text-blue-700 hover:underline">Quản lý nhà cung cấp</a>
                    @endif
                </label>

                <label class="grid min-w-0 gap-1.5 text-xs font-semibold text-slate-600">
                    Giá bán (₫)
                    <input required type="number" step="0.01" min="0" name="price" value="{{ old('price', $product->price) }}" class="h-11 min-h-0 w-full min-w-0 rounded-xl border-slate-300 px-3 py-2.5 text-sm font-normal">
                    @error('price')<span role="alert" class="font-normal text-rose-700">{{ $message }}</span>@enderror
                </label>

                <label class="grid min-w-0 gap-1.5 text-xs font-semibold text-slate-600">
                    Giá so sánh (tùy chọn)
                    <input type="number" step="0.01" min="0" name="compare_at_price" value="{{ old('compare_at_price', $product->compare_at_price) }}" class="h-11 min-h-0 w-full min-w-0 rounded-xl border-slate-300 px-3 py-2.5 text-sm font-normal">
                    @error('compare_at_price')<span role="alert" class="font-normal text-rose-700">{{ $message }}</span>@enderror
                </label>

                <label class="flex items-center gap-2 self-center text-sm font-semibold text-slate-700">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active ?? true)) class="size-4 rounded border-slate-300 text-blue-700 focus:ring-blue-600">
                    Đang kinh doanh
                </label>

                <label class="grid min-w-0 gap-1.5 text-xs font-semibold text-slate-600 sm:col-span-2">
                    Mô tả
                    <textarea name="description" rows="3" maxlength="10000" class="w-full min-w-0 rounded-xl border-slate-300 text-sm font-normal">{{ old('description', $product->description) }}</textarea>
                    @error('description')<span role="alert" class="font-normal text-rose-700">{{ $message }}</span>@enderror
                </label>

                <label class="grid min-w-0 gap-1.5 text-xs font-semibold text-slate-600 sm:col-span-2">
                    Thông số kỹ thuật <span class="font-normal text-slate-400">Mỗi dòng: Tên thông số: Giá trị</span>
                    <textarea name="specifications_text" rows="5" placeholder="Điện áp: 5V&#10;Gói: DIP-8" class="w-full min-w-0 rounded-xl border-slate-300 font-mono text-sm font-normal">{{ old('specifications_text', collect($product->specifications ?? [])->map(fn ($value, $key) => $key.': '.$value)->implode("\n")) }}</textarea>
                    @error('specifications_text')<span role="alert" class="font-normal text-rose-700">{{ $message }}</span>@enderror
                </label>

                <div data-product-image-field class="grid min-w-0 gap-4 sm:col-span-2 sm:grid-cols-[minmax(0,1fr)_176px]">
                    <div class="grid min-w-0 content-start gap-4">
                        <label class="grid min-w-0 gap-1.5 text-xs font-semibold text-slate-600">
                            Ảnh sản phẩm
                            <input type="file" name="image" data-image-file-input accept="image/jpeg,image/png,image/webp" aria-describedby="product-image-help" class="block w-full min-w-0 rounded-xl border border-slate-300 px-3 py-2.5 text-sm font-normal file:mr-3 file:rounded-lg file:border-0 file:bg-blue-50 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-blue-800">
                            <span id="product-image-help" class="font-normal leading-5 text-slate-500">Chọn ảnh JPG, PNG hoặc WebP, tối đa 5 MB. Ảnh được tải lên Cloudinary khi lưu sản phẩm.</span>
                            @error('image')<span role="alert" class="font-normal text-rose-700">{{ $message }}</span>@enderror
                        </label>
                        <label class="grid min-w-0 gap-1.5 text-xs font-semibold text-slate-600">
                            Hoặc dùng URL ảnh có sẵn
                            <input type="url" name="image_url" data-image-url-input value="{{ old('image_url', $product->image_url) }}" placeholder="https://..." class="h-11 min-h-0 w-full min-w-0 rounded-xl border-slate-300 px-3 py-2.5 text-sm font-normal disabled:bg-slate-100 disabled:text-slate-400">
                            <span class="font-normal leading-5 text-slate-500">Ảnh vừa chọn sẽ thay URL hiện tại. Không chọn ảnh mới để giữ ảnh đang dùng.</span>
                            @error('image_url')<span role="alert" class="font-normal text-rose-700">{{ $message }}</span>@enderror
                        </label>
                    </div>
                    <div class="grid aspect-square place-items-center overflow-hidden rounded-xl border border-slate-200 bg-slate-50 p-3">
                        <img data-image-preview src="{{ old('image_url', $product->image_url) }}" alt="Xem trước ảnh sản phẩm" @if (! old('image_url', $product->image_url)) hidden @endif class="size-full object-contain">
                        <p data-image-preview-empty @if (old('image_url', $product->image_url)) hidden @endif class="text-center text-xs text-slate-500">Chọn ảnh hoặc dán URL để xem trước</p>
                        <p data-image-preview-error hidden class="text-center text-xs text-rose-700">Không xem trước được ảnh này.</p>
                    </div>
                </div>

                <label class="grid min-w-0 gap-1.5 text-xs font-semibold text-slate-600 sm:col-span-2">
                    URL datasheet PDF
                    <input type="url" name="datasheet_url" value="{{ old('datasheet_url', $product->datasheet_url) }}" class="h-11 min-h-0 w-full min-w-0 rounded-xl border-slate-300 px-3 py-2.5 text-sm font-normal">
                    @error('datasheet_url')<span role="alert" class="font-normal text-rose-700">{{ $message }}</span>@enderror
                </label>
            </section>

            <section class="grid min-w-0 gap-4 rounded-2xl border border-blue-100 bg-blue-50/60 p-5 sm:p-7">
                <div>
                    <h2 class="text-lg font-bold text-[#172554]">Thông tin kho</h2>
                    <p class="mt-1 text-xs leading-5 text-slate-600">Tồn kho, ngưỡng cảnh báo và giá vốn được quản lý trong phần Kho & kiểm kê qua giao dịch nhập hoặc điều chỉnh kho.</p>
                </div>
                @if ($product->exists)
                    <dl class="grid min-w-0 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                        <div class="min-w-0 rounded-xl border border-white bg-white/80 p-4"><dt class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Tồn thực tế</dt><dd class="mt-2 text-lg font-black text-[#172554]">{{ number_format($product->stock) }}</dd></div>
                        <div class="min-w-0 rounded-xl border border-white bg-white/80 p-4"><dt class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Đang giữ</dt><dd class="mt-2 text-lg font-black text-[#172554]">{{ number_format($product->reserved_stock) }}</dd></div>
                        <div class="min-w-0 rounded-xl border border-white bg-white/80 p-4"><dt class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Ngưỡng tồn tối thiểu</dt><dd class="mt-2 text-lg font-black text-[#172554]">{{ number_format($product->minimum_stock) }}</dd></div>
                        <div class="min-w-0 rounded-xl border border-white bg-white/80 p-4"><dt class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Giá vốn bình quân</dt><dd class="mt-2 break-words text-lg font-black text-[#172554]">{{ $product->cost_price !== null ? number_format((float) $product->cost_price, 0, ',', '.').'₫' : 'Chưa có' }}</dd></div>
                    </dl>
                    @if (in_array(auth()->user()?->role, ['admin', 'warehouse'], true))
                        <a href="{{ route('admin.inventory.index', ['q' => $product->sku]) }}" class="w-fit text-xs font-bold text-blue-800 hover:underline">Mở Kho & kiểm kê cho sản phẩm này →</a>
                    @endif
                @else
                    <p class="rounded-xl border border-white bg-white/80 p-4 text-sm leading-6 text-slate-600">Sản phẩm mới bắt đầu với tồn kho bằng 0. Sau khi tạo, mở Kho & kiểm kê để ghi nhận tồn đầu kỳ hoặc nhập hàng.</p>
                @endif
            </section>

            <section class="min-w-0 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Giá bậc thang</h2>
                    <p class="mt-1 text-xs leading-5 text-slate-500">Mỗi bậc gồm số lượng bắt đầu áp dụng và đơn giá. Bỏ trống cả hai ô nếu không dùng bậc đó.</p>
                </div>
                <div class="mt-5 grid min-w-0 gap-3 md:grid-cols-3">
                    @for ($i = 0; $i < 3; $i++)
                        <div class="grid min-w-0 content-start gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4">
                            <h3 class="text-xs font-bold text-slate-700">Bậc {{ $i + 1 }}</h3>
                            <label class="grid min-w-0 gap-1.5 text-[10px] font-bold text-slate-600">
                                Áp dụng từ số lượng
                                <input type="number" min="2" max="1000000" step="1" name="tiers[{{ $i }}][minimum_quantity]" value="{{ old("tiers.$i.minimum_quantity", $retailTiers[$i]->minimum_quantity ?? [10, 100, 1000][$i]) }}" class="w-full min-w-0 min-h-11 rounded-lg border-slate-300 px-3 py-2.5 text-sm font-normal">
                                @error("tiers.$i.minimum_quantity")<span role="alert" class="font-normal text-rose-700">{{ $message }}</span>@enderror
                            </label>
                            <label class="grid min-w-0 gap-1.5 text-[10px] font-bold text-slate-600">
                                Đơn giá (₫)
                                <input type="number" min="0" max="9999999999" step="0.01" name="tiers[{{ $i }}][unit_price]" value="{{ old("tiers.$i.unit_price", $retailTiers[$i]->unit_price ?? '') }}" class="w-full min-w-0 min-h-11 rounded-lg border-slate-300 px-3 py-2.5 text-sm font-normal">
                                @error("tiers.$i.unit_price")<span role="alert" class="font-normal text-rose-700">{{ $message }}</span>@enderror
                            </label>
                        </div>
                    @endfor
                </div>
                @error('tiers')<p role="alert" class="mt-3 text-xs text-rose-700">{{ $message }}</p>@enderror
            </section>

            <div class="flex flex-wrap justify-end gap-2">
                <a href="{{ route('admin.products.index') }}" class="inline-flex min-h-11 items-center rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-50">Hủy</a>
                <button type="submit" class="min-h-11 rounded-xl bg-[#172554] px-5 py-2.5 text-sm font-bold text-white transition hover:bg-blue-900">{{ $product->exists ? 'Lưu sản phẩm' : 'Tạo sản phẩm' }}</button>
            </div>
        </form>
    </div>
@endsection
