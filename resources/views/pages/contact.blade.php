@extends('layouts.store')

@section('title', 'Liên hệ cửa hàng')

@section('content')
<section class="contact-page mx-auto max-w-[80rem] px-6 py-8 sm:px-10 sm:py-12 xl:px-12 xl:py-14" aria-label="Liên hệ cửa hàng">
    <div class="contact-shell overflow-hidden rounded-md border border-[#dce4f1] bg-white">
        <div class="grid lg:grid-cols-[.8fr_1.2fr]">
            <aside class="contact-intro bg-[#102448] p-5 text-white sm:p-8 xl:p-12">
                <span class="inline-flex min-h-12 w-fit items-center gap-2.5 rounded-full border border-white/40 px-4 text-sm font-semibold text-white sm:text-base">
                    <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path d="M20.2 13.1 13 20.3a1.5 1.5 0 0 1-2.1 0L3.7 13a1.5 1.5 0 0 1-.4-1L3 4.3a1.3 1.3 0 0 1 1.3-1.3l7.7.3a1.5 1.5 0 0 1 1 .4l7.2 7.2a1.5 1.5 0 0 1 0 2.2Z" />
                        <circle cx="8" cy="8" r="1.3" />
                    </svg>
                    Hỗ trợ từ cửa hàng
                </span>

                <h1 class="contact-intro-heading mt-8 max-w-[34rem] text-4xl font-bold tracking-tight sm:text-[44px]">
                    Chúng tôi có thể giúp gì cho bạn?
                </h1>
                <p class="mt-6 max-w-xl text-base leading-8 text-blue-100 sm:text-lg">
                    Gửi câu hỏi về sản phẩm, đơn hàng hoặc linh kiện thay thế. Yêu cầu sẽ được lưu để đội ngũ cửa hàng tiếp nhận.
                </p>

                <div class="my-8 border-t border-white/15"></div>

                <div class="grid gap-7">
                    <a href="{{ route('products.index') }}" class="contact-feature group flex items-center gap-4 rounded-xl text-white transition-transform hover:-translate-y-0.5">
                        <span class="contact-feature-icon grid size-16 shrink-0 place-items-center rounded-full bg-white/10 text-white transition-colors group-hover:bg-white/15">
                            <svg viewBox="0 0 24 24" class="size-8" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M4 13v-2a8 8 0 0 1 16 0v2" />
                                <path d="M4 12H3v6h4v-6H4Zm16 0h1v6h-4v-6h3Z" />
                                <path d="M17 18a5 5 0 0 1-5 3h-2" />
                            </svg>
                        </span>
                        <span>
                            <strong class="block text-base font-bold sm:text-lg">Tra cứu linh kiện</strong>
                            <span class="mt-1 block text-sm leading-6 text-blue-100/85 sm:text-base">Tìm theo mã SKU, MPN và thông số</span>
                        </span>
                    </a>

                    <a href="{{ route('pages.promotions') }}" class="contact-feature group flex items-center gap-4 rounded-xl text-white transition-transform hover:-translate-y-0.5">
                        <span class="contact-feature-icon grid size-16 shrink-0 place-items-center rounded-full bg-white/10 text-white transition-colors group-hover:bg-white/15">
                            <svg viewBox="0 0 24 24" class="size-8" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2-5.6-3-5.6 3 1.1-6.2L3 9.6l6.2-.9L12 3Z" />
                            </svg>
                        </span>
                        <span>
                            <strong class="block text-base font-bold sm:text-lg">Ưu đãi đang áp dụng</strong>
                            <span class="mt-1 block text-sm leading-6 text-blue-100/85 sm:text-base">Xem mã và điều kiện của từng chương trình</span>
                        </span>
                    </a>
                </div>
            </aside>

            <section class="contact-form-panel p-5 sm:p-8 xl:px-12 xl:pb-8 xl:pt-12" aria-labelledby="contact-form-heading">
                <header class="mb-7">
                    <p class="text-sm font-bold uppercase tracking-[.08em] text-blue-600 sm:text-base">Biểu mẫu hỗ trợ</p>
                    <h2 id="contact-form-heading" class="mt-4 text-3xl font-bold tracking-tight text-[#142747] sm:text-[42px]">
                        Gửi yêu cầu liên hệ
                    </h2>
                    <p id="contact-form-description" class="mt-3 text-base leading-7 text-slate-600 sm:text-lg">
                        Các trường có dấu * là bắt buộc. Thông tin của bạn chỉ dùng để phản hồi yêu cầu này.
                    </p>
                </header>

                @if (session('success'))
                    <div role="status" class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-900">
                        {{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('contact.store') }}" aria-describedby="contact-form-description" class="contact-form grid gap-x-5 gap-y-4 sm:grid-cols-2">
                    @csrf

                    <label class="contact-field grid gap-1.5 text-base font-semibold text-[#102448] sm:text-lg">
                        Họ và tên *
                        <input id="contact-name" name="name" value="{{ old('name') }}" autocomplete="name" required maxlength="120" class="contact-control w-full rounded-xl border px-5 py-4 text-base" placeholder="Nguyễn Văn An">
                        @error('name')
                            <span class="text-sm font-medium text-rose-600">{{ $message }}</span>
                        @enderror
                    </label>

                    <label class="contact-field grid gap-1.5 text-base font-semibold text-[#102448] sm:text-lg">
                        Email *
                        <input id="contact-email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required maxlength="255" class="contact-control w-full rounded-xl border px-5 py-4 text-base" placeholder="ban@example.com">
                        @error('email')
                            <span class="text-sm font-medium text-rose-600">{{ $message }}</span>
                        @enderror
                    </label>

                    <label class="contact-field grid gap-1.5 text-base font-semibold text-[#102448] sm:col-span-2 sm:text-lg">
                        Số điện thoại
                        <input id="contact-phone" type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel" maxlength="30" class="contact-control w-full rounded-xl border px-5 py-4 text-base" placeholder="09xx xxx xxx">
                        @error('phone')
                            <span class="text-sm font-medium text-rose-600">{{ $message }}</span>
                        @enderror
                    </label>

                    <label class="contact-field grid gap-1.5 text-base font-semibold text-[#102448] sm:col-span-2 sm:text-lg">
                        Chủ đề *
                        <input id="contact-subject" name="subject" value="{{ old('subject', $subject) }}" required maxlength="120" class="contact-control w-full rounded-xl border px-5 py-4 text-base" placeholder="Ví dụ: Hỗ trợ sản phẩm">
                        @error('subject')
                            <span class="text-sm font-medium text-rose-600">{{ $message }}</span>
                        @enderror
                    </label>

                    <label class="contact-field grid gap-1.5 text-base font-semibold text-[#102448] sm:col-span-2 sm:text-lg">
                        Nội dung yêu cầu *
                        <textarea id="contact-message" name="message" rows="3" required minlength="10" maxlength="5000" class="contact-control min-h-[104px] w-full resize-y rounded-xl border px-5 py-4 text-base" placeholder="Mô tả chi tiết vấn đề, vui lòng nêu rõ nội dung bạn cần hỗ trợ...">{{ old('message') }}</textarea>
                        @error('message')
                            <span class="text-sm font-medium text-rose-600">{{ $message }}</span>
                        @enderror
                    </label>

                    <div class="contact-form-footer mt-1 flex flex-col items-start justify-between gap-4 border-t border-slate-200 pt-5 sm:col-span-2 sm:flex-row sm:items-center">
                        <p class="flex items-start gap-3 text-sm leading-6 text-[#18345e] sm:text-base">
                            <svg viewBox="0 0 24 24" class="mt-0.5 size-6 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <circle cx="12" cy="12" r="9" />
                                <path d="M12 11v5m0-8h.01" stroke-linecap="round" />
                            </svg>
                            <span>Cửa hàng sẽ phản hồi qua thông tin liên hệ bạn cung cấp.</span>
                        </p>
                        <button type="submit" class="contact-submit inline-flex min-h-[56px] w-full items-center justify-center gap-2 rounded-xl bg-[#102448] px-7 text-base font-bold text-white transition hover:-translate-y-0.5 hover:bg-[#173b72] sm:w-auto">
                            Gửi yêu cầu
                            <span aria-hidden="true">→</span>
                        </button>
                    </div>
                </form>
            </section>
        </div>
    </div>
</section>
@endsection
