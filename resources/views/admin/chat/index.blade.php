@extends('layouts.admin')

@section('title', 'Tin nhắn')

@section('content')
    <div class="grid gap-6" data-admin-chat
        data-conversations-url="{{ route('admin.chat.conversations') }}"
        data-messages-url-template="{{ route('admin.chat.messages', ['conversation' => '__conversation__']) }}"
        data-read-url-template="{{ route('admin.chat.read', ['conversation' => '__conversation__']) }}"
        data-send-url-template="{{ route('admin.chat.store', ['conversation' => '__conversation__']) }}">
        <header class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-[.16em] text-[#6842d5]">Hỗ trợ khách hàng</p>
                <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-[#211d32] sm:text-3xl">Tin nhắn</h1>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-[#777184]">Theo dõi hội thoại và trả lời khách hàng trong cùng một nơi.</p>
            </div>
            <span class="inline-flex min-h-9 items-center gap-2 rounded-full bg-white px-3 text-xs font-semibold text-[#706b7d] ring-1 ring-[#eeeaf5]">
                <span class="size-2 rounded-full bg-emerald-500"></span>
                Cập nhật tự động
            </span>
        </header>

        <section class="grid min-h-[620px] overflow-hidden rounded-[22px] border border-[#ece8f3] bg-white shadow-[0_12px_36px_rgba(45,35,72,.06)] lg:grid-cols-[320px_minmax(0,1fr)]">
            <aside class="flex min-h-0 flex-col border-b border-[#eeeaf5] lg:border-b-0 lg:border-r" data-chat-list-panel aria-label="Danh sách hội thoại với khách hàng">
                <div class="border-b border-[#f0edf5] px-5 py-4">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <h2 class="text-sm font-bold text-[#302b40]">Danh sách hội thoại</h2>
                            <p class="mt-1 text-xs text-[#9691a2]">Tin nhắn mới sẽ hiện ở đầu danh sách</p>
                        </div>
                        <span class="grid size-9 place-items-center rounded-xl bg-[#f3efff] text-[#6842d5]" aria-hidden="true">
                            <svg viewBox="0 0 24 24" class="size-[18px]" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 5h16v12H8l-4 4z"/><path d="M8 9h8m-8 4h5"/></svg>
                        </span>
                    </div>
                </div>
                <div class="min-h-0 flex-1 overflow-y-auto p-2" data-chat-conversation-list>
                    <p class="px-4 py-8 text-center text-sm text-[#9691a2]" data-chat-list-empty>Chưa có hội thoại nào.</p>
                    <button type="button" class="admin-chat-load-more" data-chat-load-more hidden>Tải hội thoại cũ hơn</button>
                </div>
            </aside>

            <section class="flex min-h-[560px] min-w-0 flex-col bg-[#fcfbfe]" data-chat-workspace aria-label="Nội dung hội thoại">
                <div class="grid flex-1 place-items-center px-6 py-12 text-center" data-chat-empty-state>
                    <div class="max-w-sm">
                        <span class="mx-auto grid size-14 place-items-center rounded-2xl bg-[#f1edfb] text-[#6842d5]" aria-hidden="true">
                            <svg viewBox="0 0 24 24" class="size-7" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M4 5h16v12H8l-4 4z"/><path d="M8 9h8m-8 4h5"/></svg>
                        </span>
                        <h2 class="mt-5 text-base font-bold text-[#302b40]">Chọn một hội thoại</h2>
                        <p class="mt-2 text-sm leading-6 text-[#8a8597]">Chọn khách hàng trong danh sách để xem nội dung và gửi trả lời.</p>
                    </div>
                </div>

                <div class="flex min-h-0 flex-1 flex-col" data-chat-thread hidden>
                    <header class="flex min-h-[76px] items-center gap-3 border-b border-[#eeeaf5] bg-white px-4 py-3 sm:px-6">
                        <button type="button" class="grid size-10 shrink-0 place-items-center rounded-xl border border-[#eeeaf5] text-[#706b7d] lg:hidden" data-chat-back aria-label="Quay lại danh sách hội thoại">
                            <svg viewBox="0 0 24 24" class="size-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m15 18-6-6 6-6M9 12h12"/></svg>
                        </button>
                        <span class="grid size-10 shrink-0 place-items-center rounded-full bg-[#f1edfb] text-sm font-bold text-[#6842d5]" data-chat-avatar aria-hidden="true">K</span>
                        <span class="min-w-0 flex-1">
                            <strong class="block truncate text-sm font-bold text-[#302b40]" data-chat-customer-name>Khách hàng</strong>
                            <span class="mt-1 block truncate text-xs text-[#9691a2]" data-chat-customer-email>Khách truy cập</span>
                        </span>
                        <span class="hidden items-center gap-2 text-xs font-medium text-[#8a8597] sm:inline-flex">
                            <span class="size-2 rounded-full bg-emerald-500"></span>
                            Đang trao đổi
                        </span>
                    </header>
                    <div class="min-h-0 flex-1 overflow-y-auto px-4 py-5 sm:px-6" data-chat-message-list role="log" aria-label="Tin nhắn trong hội thoại" aria-live="polite" aria-relevant="additions text">
                        <p class="py-10 text-center text-sm text-[#9691a2]" data-chat-empty>Chưa có tin nhắn.</p>
                    </div>
                    <p class="px-4 text-sm text-rose-700 sm:px-6" data-chat-error role="alert" hidden></p>
                    <form class="flex items-end gap-2 border-t border-[#eeeaf5] bg-white p-3 sm:gap-3 sm:px-5 sm:py-4" data-chat-form>
                        <label class="sr-only" for="admin-chat-input">Tin nhắn trả lời</label>
                        <input id="admin-chat-input" class="min-h-11 min-w-0 flex-1 rounded-xl border border-[#e8e4ef] bg-[#fcfbfe] px-4 text-sm text-[#302b40] outline-none transition placeholder:text-[#aaa5b7] focus:border-[#9a83e7] focus:ring-4 focus:ring-[#6842d5]/10" data-chat-input type="text" maxlength="2000" autocomplete="off" placeholder="Viết tin nhắn trả lời..." required>
                        <button type="submit" class="grid size-11 shrink-0 place-items-center rounded-xl bg-[#6842d5] text-white shadow-[0_6px_14px_rgba(104,66,213,.2)] transition hover:bg-[#5836c2] active:scale-95 disabled:cursor-wait disabled:opacity-60" data-chat-send aria-label="Gửi trả lời">
                            <svg viewBox="0 0 24 24" class="size-[19px]" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m21 3-7.2 18-3.7-7.1L3 10.2 21 3Z"/><path d="M10.1 13.9 15 9"/></svg>
                        </button>
                    </form>
                </div>
            </section>
        </section>
    </div>
@endsection
