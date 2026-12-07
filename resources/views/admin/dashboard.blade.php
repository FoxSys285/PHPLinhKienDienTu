@extends('layouts.admin')

@section('title', 'Tổng quan quản trị')

@section('content')
@php
    $currentRole = auth()->user()->role;
    $statusLabels = [
        'pending_confirmation' => 'Chờ xác nhận',
        'pending_payment' => 'Chờ thanh toán',
        'confirmed' => 'Đã xác nhận',
        'preparing' => 'Đang chuẩn bị hàng',
        'awaiting_pickup' => 'Chờ đơn vị vận chuyển',
        'handed_over' => 'Đã bàn giao vận chuyển',
        'in_transit' => 'Đang trung chuyển',
        'out_for_delivery' => 'Đang giao hàng',
        'shipped' => 'Đang trung chuyển',
        'completed' => 'Đã hoàn tất',
        'delivery_failed' => 'Giao hàng thất bại',
        'failed' => 'Giao hàng thất bại',
        'returning' => 'Đang hoàn hàng',
        'returned' => 'Đã hoàn hàng',
        'cancelled' => 'Đã hủy',
    ];
    $statusTone = [
        'pending_confirmation' => 'bg-amber-50 text-amber-800 ring-amber-200',
        'pending_payment' => 'bg-orange-50 text-orange-800 ring-orange-200',
        'confirmed' => 'bg-blue-50 text-blue-800 ring-blue-200',
        'preparing' => 'bg-blue-50 text-blue-800 ring-blue-200',
        'awaiting_pickup' => 'bg-sky-50 text-sky-800 ring-sky-200',
        'handed_over' => 'bg-sky-50 text-sky-800 ring-sky-200',
        'in_transit' => 'bg-indigo-50 text-indigo-800 ring-indigo-200',
        'out_for_delivery' => 'bg-indigo-50 text-indigo-800 ring-indigo-200',
        'shipped' => 'bg-indigo-50 text-indigo-800 ring-indigo-200',
        'delivery_failed' => 'bg-rose-50 text-rose-800 ring-rose-200',
        'failed' => 'bg-rose-50 text-rose-800 ring-rose-200',
        'returning' => 'bg-orange-50 text-orange-800 ring-orange-200',
    ];
    $metrics = [
        ['label' => 'Doanh thu hôm nay', 'value' => number_format((float) $revenueToday, 0, ',', '.').' ₫', 'detail' => 'Đơn hàng đã hoàn tất', 'icon' => 'revenue', 'tone' => 'text-[#6842d5]', 'surface' => 'bg-[#f2edff]'],
        ['label' => 'Đơn hàng hôm nay', 'value' => number_format($ordersToday), 'detail' => 'Phát sinh trong ngày', 'icon' => 'orders', 'tone' => 'text-[#4272d5]', 'surface' => 'bg-[#edf3ff]'],
        ['label' => 'Chờ xác nhận', 'value' => number_format($pendingConfirmationOrders), 'detail' => 'Đơn cần phản hồi', 'icon' => 'pending', 'tone' => 'text-[#c17b19]', 'surface' => 'bg-[#fff5e5]'],
        ['label' => 'Khách hàng mới', 'value' => number_format($newCustomers), 'detail' => 'Đăng ký trong ngày', 'icon' => 'customers', 'tone' => 'text-[#288b69]', 'surface' => 'bg-[#eaf8f1]'],
        ['label' => 'Tồn kho thấp', 'value' => number_format($lowStock), 'detail' => 'Sản phẩm cần kiểm tra', 'icon' => 'inventory', 'tone' => 'text-[#cf5664]', 'surface' => 'bg-[#fff0f1]'],
    ];
    if ($isAdministrator) {
        $metrics[] = ['label' => 'Yêu cầu liên hệ', 'value' => number_format($unresolvedContactCount), 'detail' => 'Đang chờ xử lý', 'icon' => 'messages', 'tone' => 'text-[#5a68d7]', 'surface' => 'bg-[#eef0ff]'];
    }

    $quickActions = [
        ['route' => 'admin.orders.index', 'label' => 'Quản lý đơn hàng', 'icon' => 'orders'],
    ];
    if (in_array($currentRole, ['admin', 'sales'], true)) {
        $quickActions[] = ['route' => 'admin.products.index', 'label' => 'Sản phẩm', 'icon' => 'products'];
    }
    if (in_array($currentRole, ['admin', 'warehouse'], true)) {
        $quickActions[] = ['route' => 'admin.inventory.index', 'label' => 'Kho & kiểm kê', 'icon' => 'inventory'];
    }
    if ($currentRole === 'admin') {
        $quickActions[] = ['route' => 'admin.reports.index', 'label' => 'Thống kê', 'icon' => 'reports'];
    }

    $spotlightOrder = $ordersToProcess->first();
@endphp

<div class="mx-auto max-w-[1500px]">
    <div class="mb-6 flex flex-col gap-4 px-1 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-xs font-bold uppercase tracking-[.14em] text-[#8a73cf]">Tổng quan cửa hàng</p>
            <h1 class="mt-1.5 text-[27px] font-black tracking-tight text-[#211d32] sm:text-[32px]">Xin chào, {{ auth()->user()->name }}</h1>
            <p class="mt-1 text-sm text-[#817c8e]">Tình hình vận hành cửa hàng trong hôm nay.</p>
        </div>
        <div class="inline-flex min-h-10 w-fit items-center gap-2 rounded-xl border border-white bg-white px-3.5 text-xs font-semibold text-[#625d70] shadow-[0_4px_14px_rgba(53,42,83,.05)]">
            <svg viewBox="0 0 24 24" class="size-4 text-[#7650e4]" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3.5" y="5" width="17" height="16" rx="2.5"/><path d="M7.5 3v4m9-4v4M4 9.5h16"/></svg>
            Hôm nay · {{ now()->format('d/m/Y') }}
        </div>
    </div>

    <section aria-label="Chỉ số cửa hàng" data-guide-target="overview-metrics" class="grid grid-cols-2 gap-3 xl:grid-cols-3 2xl:grid-cols-6">
        @foreach ($metrics as $metric)
            <article class="min-w-0 rounded-[20px] border border-white bg-white p-4 shadow-[0_8px_28px_rgba(53,42,83,.055)] transition duration-200 hover:-translate-y-0.5 hover:shadow-[0_14px_32px_rgba(53,42,83,.09)] sm:p-4.5">
                <div class="flex items-center justify-between gap-2">
                    <p class="min-h-8 text-xs font-semibold leading-4 text-[#777285]">{{ $metric['label'] }}</p>
                    <span @class(['grid size-9 shrink-0 place-items-center rounded-xl', $metric['surface'], $metric['tone']])>
                        @switch($metric['icon'])
                            @case('revenue')
                                <svg viewBox="0 0 24 24" class="size-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 3v18m4-14.5c-.8-1-2.1-1.5-4-1.5-2.4 0-4 1.2-4 3s1.5 2.7 4 3.5 4 1.4 4 3.5-1.7 3.5-4 3.5c-1.8 0-3.4-.7-4.3-1.9"/></svg>
                                @break
                            @case('orders')
                                <svg viewBox="0 0 24 24" class="size-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m4 7 8-4 8 4-8 4-8-4Z"/><path d="m4 12 8 4 8-4M4 17l8 4 8-4M12 11v5"/></svg>
                                @break
                            @case('pending')
                                <svg viewBox="0 0 24 24" class="size-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                                @break
                            @case('customers')
                                <svg viewBox="0 0 24 24" class="size-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0M17 8h5m-2.5-2.5v5"/></svg>
                                @break
                            @case('inventory')
                                <svg viewBox="0 0 24 24" class="size-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 7h18v14H3zM7 7V4h10v3M7 11h10m-10 4h6"/></svg>
                                @break
                            @case('messages')
                                <svg viewBox="0 0 24 24" class="size-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 5h16v12H8l-4 4z"/><path d="M8 9h8m-8 4h5"/></svg>
                                @break
                        @endswitch
                    </span>
                </div>
                <p class="mt-2 truncate text-[22px] font-black tracking-tight text-[#211d32] sm:text-[25px]">{{ $metric['value'] }}</p>
                <p class="mt-1 truncate text-[10px] font-medium text-[#9a95a6]">{{ $metric['detail'] }}</p>
            </article>
        @endforeach
    </section>

    <div data-guide-target="overview-actions" class="mt-5 grid items-start gap-4 xl:grid-cols-[minmax(0,1.55fr)_minmax(285px,.85fr)]">
        <section class="min-w-0 overflow-hidden rounded-[22px] border border-white bg-white shadow-[0_8px_30px_rgba(53,42,83,.055)]">
            <div class="flex flex-wrap items-center justify-between gap-3 px-5 pb-3 pt-5 sm:px-6">
                <div>
                    <h2 class="text-[15px] font-extrabold tracking-tight text-[#29243a]">Đơn hàng cần xử lý</h2>
                    <p class="mt-1 text-xs text-[#8b8697]">Các đơn chưa hoàn tất hoặc chưa hủy</p>
                </div>
                <a href="{{ route('admin.orders.index') }}" class="inline-flex min-h-9 shrink-0 items-center gap-1.5 rounded-xl bg-[#f3efff] px-3 text-[11px] font-bold text-[#6842d5] transition hover:bg-[#eae3ff]">
                    Tất cả đơn hàng <span aria-hidden="true">→</span>
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[680px] border-collapse text-left">
                    <thead>
                        <tr class="border-y border-[#f1eef6] bg-[#fbfaff] text-[10px] font-bold uppercase tracking-[.08em] text-[#9691a2]">
                            <th scope="col" class="px-5 py-3 font-semibold sm:px-6">Mã đơn</th>
                            <th scope="col" class="px-4 py-3 font-semibold">Khách hàng</th>
                            <th scope="col" class="px-4 py-3 font-semibold">Ngày tạo</th>
                            <th scope="col" class="px-4 py-3 text-right font-semibold">Tổng tiền</th>
                            <th scope="col" class="px-5 py-3 text-right font-semibold sm:px-6">Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#f3f0f7]">
                        @forelse ($ordersToProcess as $order)
                            <tr class="text-xs text-[#575266]">
                                <td class="px-5 py-3.5 sm:px-6">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="font-mono text-[11px] font-extrabold text-[#44386b] hover:text-[#6842d5]">{{ $order->order_number }}</a>
                                </td>
                                <td class="max-w-44 truncate px-4 py-3.5 font-semibold text-[#4a4558]">{{ $order->customer_name }}</td>
                                <td class="whitespace-nowrap px-4 py-3.5 text-[#8b8697]">{{ $order->created_at->format('d/m · H:i') }}</td>
                                <td class="whitespace-nowrap px-4 py-3.5 text-right font-bold text-[#302b40]">{{ number_format((float) $order->total, 0, ',', '.') }} ₫</td>
                                <td class="px-5 py-3.5 text-right sm:px-6">
                                    <span @class(['inline-flex whitespace-nowrap rounded-full px-2.5 py-1 text-[10px] font-bold ring-1 ring-inset', $statusTone[$order->status] ?? 'bg-slate-50 text-slate-600 ring-slate-200'])>{{ $statusLabels[$order->status] ?? $order->status }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center">
                                    <span class="mx-auto grid size-11 place-items-center rounded-2xl bg-[#f3efff] text-[#7650e4]" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m5 12 4 4L19 6"/></svg>
                                    </span>
                                    <strong class="mt-3 block text-sm font-bold text-[#393448]">Không có đơn hàng cần xử lý</strong>
                                    <p class="mt-1 text-xs text-[#8b8697]">Đơn hàng đang ở trạng thái hoàn tất.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <div class="grid gap-4">
            @if ($spotlightOrder)
                <a href="{{ route('admin.orders.show', $spotlightOrder) }}" class="group relative overflow-hidden rounded-[22px] bg-gradient-to-br from-[#7951e8] via-[#7046df] to-[#5432bf] p-5 text-white shadow-[0_14px_30px_rgba(104,66,213,.22)] transition duration-200 hover:-translate-y-0.5 hover:shadow-[0_18px_34px_rgba(104,66,213,.3)]">
                    <span class="absolute -right-9 -top-12 size-36 rounded-full border border-white/10 bg-white/5" aria-hidden="true"></span>
                    <span class="absolute -bottom-16 right-16 size-32 rounded-full border border-white/10" aria-hidden="true"></span>
                    <span class="relative flex items-center justify-between gap-3">
                        <span>
                            <span class="block text-[10px] font-bold uppercase tracking-[.14em] text-white/70">Đơn gần nhất cần xử lý</span>
                            <strong class="mt-2 block font-mono text-lg font-extrabold tracking-wide">{{ $spotlightOrder->order_number }}</strong>
                        </span>
                        <span class="grid size-11 shrink-0 place-items-center rounded-2xl bg-white/15 ring-1 ring-white/20" aria-hidden="true">
                            <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
                        </span>
                    </span>
                    <span class="relative mt-4 flex items-end justify-between gap-3 border-t border-white/15 pt-3">
                        <span>
                            <span class="block truncate text-xs font-semibold text-white/80">{{ $spotlightOrder->customer_name }}</span>
                            <span class="mt-1 block text-[10px] text-white/65">{{ $statusLabels[$spotlightOrder->status] ?? $spotlightOrder->status }}</span>
                        </span>
                        <strong class="shrink-0 text-sm font-extrabold">{{ number_format((float) $spotlightOrder->total, 0, ',', '.') }} ₫</strong>
                    </span>
                </a>
            @else
                <div class="rounded-[22px] border border-white bg-white p-5 shadow-[0_8px_30px_rgba(53,42,83,.055)]">
                    <h2 class="text-sm font-extrabold text-[#29243a]">Đơn hàng đang ổn định</h2>
                    <p class="mt-1 text-xs leading-5 text-[#8b8697]">Hiện không có đơn cần ưu tiên xử lý.</p>
                </div>
            @endif

            <section class="rounded-[22px] border border-white bg-white p-5 shadow-[0_8px_30px_rgba(53,42,83,.055)]">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h2 class="text-[14px] font-extrabold tracking-tight text-[#29243a]">Thao tác nhanh</h2>
                        <p class="mt-1 text-[10px] text-[#918c9d]">Lối tắt theo quyền tài khoản</p>
                    </div>
                    <span class="grid size-9 place-items-center rounded-xl bg-[#f3efff] text-[#7650e4]" aria-hidden="true">
                        <svg viewBox="0 0 24 24" class="size-[18px]" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 3v18M3 12h18"/></svg>
                    </span>
                </div>
                <div class="mt-4 grid grid-cols-2 gap-2">
                    @foreach ($quickActions as $action)
                        <a href="{{ route($action['route']) }}" class="group flex min-h-[78px] flex-col justify-between rounded-2xl border border-[#f0edf5] bg-[#fcfbfe] p-3 transition hover:-translate-y-0.5 hover:border-[#ddd3fa] hover:bg-[#f7f3ff]">
                            <span class="grid size-8 place-items-center rounded-xl bg-white text-[#7450df] shadow-[0_2px_8px_rgba(53,42,83,.06)] transition group-hover:bg-[#eee8ff]">
                                @switch($action['icon'])
                                    @case('orders')
                                        <svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M6 3.5h12v17l-2-1.5-2 1.5-2-1.5-2 1.5-2-1.5-2 1.5z"/><path d="M9 8h6m-6 4h6m-6 4h3"/></svg>
                                        @break
                                    @case('products')
                                        <svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m4 7 8-4 8 4-8 4-8-4Z"/><path d="m4 12 8 4 8-4M4 17l8 4 8-4"/></svg>
                                        @break
                                    @case('inventory')
                                        <svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 7h18v14H3zM7 7V4h10v3M7 11h10m-10 4h6"/></svg>
                                        @break
                                    @case('reports')
                                        <svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 20V10m5 10V4m5 16v-7m5 7V7M2 20h20"/></svg>
                                        @break
                                @endswitch
                            </span>
                            <span class="mt-2 text-[10px] font-bold leading-4 text-[#555064] group-hover:text-[#6842d5]">{{ $action['label'] }}</span>
                        </a>
                    @endforeach
                </div>
            </section>

            <section class="overflow-hidden rounded-[22px] border border-white bg-white p-5 shadow-[0_8px_30px_rgba(53,42,83,.055)]">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h2 class="text-[14px] font-extrabold tracking-tight text-[#29243a]">Cảnh báo tồn kho</h2>
                        <p class="mt-1 text-[10px] text-[#918c9d]">Sản phẩm dưới mức tối thiểu</p>
                    </div>
                    <a href="{{ route('admin.inventory.index') }}" class="text-[10px] font-bold text-[#6842d5] hover:underline">Mở kho →</a>
                </div>
                <div class="mt-3 divide-y divide-[#f2eff6]">
                    @forelse ($lowStockProducts as $product)
                        <a href="{{ route('admin.inventory.index', ['q' => $product->sku]) }}" class="flex items-center justify-between gap-3 py-3 transition hover:bg-[#fcfaff]">
                            <span class="min-w-0">
                                <strong class="block truncate text-xs font-bold text-[#393448]">{{ $product->name }}</strong>
                                <span class="mt-1 block truncate font-mono text-[10px] text-[#9a95a6]">{{ $product->sku }}</span>
                            </span>
                            <span class="shrink-0 rounded-full bg-rose-50 px-2 py-1 text-[10px] font-bold text-rose-700 ring-1 ring-inset ring-rose-100">{{ $product->availableStock() }} còn</span>
                        </a>
                    @empty
                        <div class="flex min-h-24 flex-col items-center justify-center py-5 text-center">
                            <span class="grid size-9 place-items-center rounded-xl bg-emerald-50 text-emerald-700" aria-hidden="true">
                                <svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m5 12 4 4L19 6"/></svg>
                            </span>
                            <p class="mt-2 text-[11px] font-medium text-[#777285]">Tồn kho đang ở mức an toàn.</p>
                        </div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>

    @if ($isAdministrator)
        <section class="mt-5 overflow-hidden rounded-[22px] border border-white bg-white p-5 shadow-[0_8px_30px_rgba(53,42,83,.055)] sm:p-6">
            <div class="flex flex-wrap items-center justify-between gap-3 pb-4">
                <div>
                    <h2 class="text-[15px] font-extrabold tracking-tight text-[#29243a]">Yêu cầu liên hệ</h2>
                    <p class="mt-1 text-xs text-[#8b8697]">Các yêu cầu mới và đang chờ phản hồi</p>
                </div>
                <a href="{{ route('admin.contact-messages.index') }}" class="inline-flex min-h-9 items-center gap-1.5 rounded-xl bg-[#f3efff] px-3 text-[11px] font-bold text-[#6842d5] transition hover:bg-[#eae3ff]">Mở hộp thư <span aria-hidden="true">→</span></a>
            </div>
            <div class="grid gap-2 sm:grid-cols-2 2xl:grid-cols-3">
                @forelse ($unresolvedContactMessages as $message)
                    <a href="{{ route('admin.contact-messages.index') }}" class="flex min-w-0 items-start justify-between gap-3 rounded-2xl border border-[#f0edf5] bg-[#fcfbfe] p-3.5 transition hover:-translate-y-0.5 hover:border-[#e2daf8] hover:bg-[#f9f6ff]">
                        <span class="min-w-0">
                            <strong class="block truncate text-xs font-bold text-[#393448]">{{ $message->subject }}</strong>
                            <span class="mt-1.5 block truncate text-[10px] text-[#8b8697]">{{ $message->name }} · {{ $message->created_at->format('d/m H:i') }}</span>
                        </span>
                        <span @class([
                            'shrink-0 rounded-full px-2.5 py-1 text-[10px] font-bold',
                            'bg-amber-50 text-amber-800' => $message->status === 'new',
                            'bg-blue-50 text-blue-800' => $message->status === 'in_progress',
                        ])>{{ $message->status === 'new' ? 'Mới' : 'Đang xử lý' }}</span>
                    </a>
                @empty
                    <div class="rounded-2xl border border-dashed border-[#e9e5f0] bg-[#fcfbfe] px-4 py-8 text-center text-xs text-[#8b8697] sm:col-span-2 2xl:col-span-3">Không có yêu cầu liên hệ nào đang chờ xử lý.</div>
                @endforelse
            </div>
        </section>
    @endif

    <section class="mt-5 overflow-hidden rounded-[22px] border border-white bg-white p-5 shadow-[0_8px_30px_rgba(53,42,83,.055)] sm:p-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="text-[15px] font-extrabold tracking-tight text-[#29243a]">Doanh thu trong tuần</h2>
                <p class="mt-1 text-xs text-[#8b8697]">{{ $revenueChart['weekStart'] }} – {{ $revenueChart['weekEnd'] }}</p>
            </div>
            <form method="GET" action="{{ route('admin.dashboard') }}" class="flex flex-wrap items-end gap-2">
                <label for="revenue-week-date" class="grid gap-1 text-[10px] font-semibold text-[#777285]">
                    Chọn ngày trong tuần
                    <input id="revenue-week-date" name="week" type="date" value="{{ $selectedDate->format('Y-m-d') }}" class="min-h-10 rounded-xl border-[#e9e5f0] bg-white px-3 py-2 text-xs text-[#29243a]">
                </label>
                <button type="submit" class="min-h-10 rounded-xl bg-[#6d45dc] px-4 py-2 text-xs font-bold text-white transition hover:bg-[#5935c0]">Xem tuần</button>
            </form>
        </div>

        <div class="mt-5 overflow-x-auto">
            <svg viewBox="0 0 960 292" class="h-auto min-w-[620px] w-full" role="img" aria-labelledby="revenue-chart-title revenue-chart-description">
                <title id="revenue-chart-title">Doanh thu từ thứ Hai đến Chủ nhật</title>
                <desc id="revenue-chart-description">Doanh thu theo ngày trong tuần {{ $revenueChart['weekStart'] }} đến {{ $revenueChart['weekEnd'] }}. Trục dọc thể hiện số tiền bằng đồng Việt Nam.</desc>
                <defs>
                    <linearGradient id="revenue-chart-area" x1="0" x2="0" y1="0" y2="1">
                        <stop offset="0%" stop-color="#7650e4" stop-opacity=".19"/>
                        <stop offset="100%" stop-color="#7650e4" stop-opacity=".01"/>
                    </linearGradient>
                </defs>

                <text x="98" y="13" fill="#8b8697" font-size="10" font-weight="600">Doanh thu (₫)</text>
                @foreach ($revenueChart['yTicks'] as $tick)
                    <line x1="98" y1="{{ number_format($tick['y'], 2, '.', '') }}" x2="900" y2="{{ number_format($tick['y'], 2, '.', '') }}" stroke="#ece8f3" stroke-dasharray="4 5"/>
                    <text x="86" y="{{ number_format($tick['y'] + 4, 2, '.', '') }}" fill="#9691a2" font-size="10" text-anchor="end">{{ $tick['label'] }}</text>
                @endforeach

                <path d="{{ $revenueChart['areaPath'] }}" fill="url(#revenue-chart-area)"/>
                <path d="{{ $revenueChart['linePath'] }}" fill="none" stroke="#7650e4" stroke-linecap="round" stroke-linejoin="round" stroke-width="3"/>

                @foreach ($revenueChart['points'] as $point)
                    <circle cx="{{ number_format($point['x'], 2, '.', '') }}" cy="{{ number_format($point['y'], 2, '.', '') }}" r="5" fill="#fff" stroke="#7650e4" stroke-width="3">
                        <title>{{ $point['weekday'] }} {{ $point['dateLabel'] }}: {{ number_format($point['revenue'], 0, ',', '.') }} ₫</title>
                    </circle>
                    <text x="{{ number_format($point['x'], 2, '.', '') }}" y="250" fill="#514b63" font-size="11" font-weight="700" text-anchor="middle">{{ $point['weekday'] }}</text>
                    <text x="{{ number_format($point['x'], 2, '.', '') }}" y="268" fill="#aaa5b5" font-size="10" text-anchor="middle">{{ $point['dateLabel'] }}</text>
                @endforeach
            </svg>
        </div>
        <ul class="sr-only">
            @foreach ($revenueChart['points'] as $point)
                <li>{{ $point['weekday'] }} {{ $point['dateLabel'] }}: {{ number_format($point['revenue'], 0, ',', '.') }} ₫</li>
            @endforeach
        </ul>
    </section>
</div>
@endsection
