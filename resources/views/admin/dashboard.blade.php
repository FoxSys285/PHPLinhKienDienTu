@extends('layouts.admin')

@section('title', 'Tổng quan quản trị')

@section('content')
@php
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
        ['label' => 'Doanh thu hôm nay', 'value' => number_format((float) $revenueToday, 0, ',', '.').'₫', 'tone' => 'text-[#172554]'],
        ['label' => 'Đơn hàng hôm nay', 'value' => number_format($ordersToday), 'tone' => 'text-[#172554]'],
        ['label' => 'Đơn chờ xác nhận', 'value' => number_format($pendingConfirmationOrders), 'tone' => 'text-amber-700'],
        ['label' => 'Khách hàng mới', 'value' => number_format($newCustomers), 'tone' => 'text-[#172554]'],
        ['label' => 'Sản phẩm tồn thấp', 'value' => number_format($lowStock), 'tone' => 'text-rose-600'],
    ];
    if ($isAdministrator) {
        $metrics[] = ['label' => 'Yêu cầu liên hệ chưa xử lý', 'value' => number_format($unresolvedContactCount), 'tone' => 'text-blue-700'];
    }
@endphp

<div class="mx-auto max-w-[1500px]">
    <div class="mb-6 px-1">
        <h1 class="text-3xl font-black tracking-tight text-[#172554] sm:text-4xl">Tổng quan quản trị</h1>
        <p class="mt-1.5 text-sm text-slate-500">Xin chào {{ auth()->user()->name }} · {{ now()->format('d/m/Y') }}</p>
    </div>

    <section aria-label="Chỉ số cửa hàng" data-guide-target="overview-metrics" class="grid grid-cols-2 gap-3 xl:grid-cols-3 xl:gap-4">
        @foreach ($metrics as $metric)
            <article class="rounded-[24px] border border-white/80 bg-white/60 p-4 shadow-[0_18px_40px_-30px_rgba(24,38,76,.55)] backdrop-blur-2xl transition duration-200 hover:-translate-y-0.5 hover:bg-white/80 sm:p-5">
                <p class="text-xs font-semibold text-slate-500">{{ $metric['label'] }}</p>
                <p class="mt-2 text-2xl font-black tracking-tight sm:text-3xl {{ $metric['tone'] }}">{{ $metric['value'] }}</p>
            </article>
        @endforeach
    </section>

    <div data-guide-target="overview-actions" class="mt-5 grid gap-4 xl:grid-cols-[1.3fr_.8fr]">
        <section class="overflow-hidden rounded-[26px] border border-white/80 bg-white/60 p-4 shadow-[0_22px_45px_-32px_rgba(24,38,76,.5)] backdrop-blur-2xl sm:p-5">
            <div class="flex items-center justify-between gap-3 px-1 pb-3">
                <div>
                    <h2 class="font-extrabold tracking-tight text-[#172554]">Đơn hàng cần xử lý</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Đơn đang chờ xác nhận, thanh toán hoặc giao hàng</p>
                </div>
                @if (in_array(auth()->user()->role, ['admin', 'sales', 'warehouse', 'accountant'], true))
                    <a href="{{ route('admin.orders.index') }}" class="shrink-0 rounded-xl border border-white bg-white/70 px-3 py-2 text-[11px] font-bold text-[#172554] transition hover:bg-white">Tất cả đơn <span aria-hidden="true">→</span></a>
                @endif
            </div>
            <div class="divide-y divide-white/80">
                @forelse ($ordersToProcess as $order)
                    <a href="{{ route('admin.orders.show', $order) }}" class="flex items-center justify-between gap-3 rounded-2xl px-2 py-3.5 transition hover:bg-white/60 sm:px-3">
                        <span class="min-w-0">
                            <strong class="block truncate font-mono text-xs font-bold text-[#172554]">{{ $order->order_number }}</strong>
                            <span class="mt-1 block truncate text-xs text-slate-500">{{ $order->customer_name }} · {{ $order->created_at->format('d/m H:i') }}</span>
                        </span>
                        <span class="shrink-0 text-right">
                            <strong class="block text-sm font-extrabold text-[#172554]">{{ number_format((float) $order->total, 0, ',', '.') }}₫</strong>
                            <span @class(['mt-1 inline-flex rounded-full px-2.5 py-1 text-[10px] font-bold ring-1 ring-inset', $statusTone[$order->status] ?? 'bg-white/80 text-slate-600 ring-slate-200'])>{{ $statusLabels[$order->status] ?? $order->status }}</span>
                        </span>
                    </a>
                @empty
                    <div class="px-3 py-10 text-center text-sm text-slate-500">Không có đơn hàng nào cần xử lý.</div>
                @endforelse
            </div>
        </section>

        <section class="overflow-hidden rounded-[26px] border border-white/80 bg-white/60 p-4 shadow-[0_22px_45px_-32px_rgba(24,38,76,.5)] backdrop-blur-2xl sm:p-5">
            <div class="px-1 pb-3">
                <h2 class="font-extrabold tracking-tight text-[#172554]">Cảnh báo tồn kho</h2>
                <p class="mt-0.5 text-xs text-slate-500">Sản phẩm sắp hết hoặc dưới mức tối thiểu</p>
            </div>
            <div class="divide-y divide-white/80">
                @forelse ($lowStockProducts as $product)
                    <a href="{{ route('admin.inventory.index', ['q' => $product->sku]) }}" class="flex items-center justify-between gap-3 rounded-2xl px-2 py-3.5 transition hover:bg-white/60 sm:px-3">
                        <span class="min-w-0">
                            <strong class="block truncate text-sm font-bold text-[#172554]">{{ $product->name }}</strong>
                            <span class="mt-1 block truncate font-mono text-[10px] text-slate-500">{{ $product->sku }}</span>
                        </span>
                        <span class="shrink-0 rounded-full bg-rose-50 px-2.5 py-1 text-xs font-black text-rose-700 ring-1 ring-rose-200">{{ $product->availableStock() }} khả dụng</span>
                    </a>
                @empty
                    <div class="flex min-h-40 flex-col items-center justify-center px-3 py-8 text-center text-sm text-slate-500">
                        <span class="mb-3 grid size-11 place-items-center rounded-full border border-emerald-200 bg-emerald-50/70 text-emerald-700" aria-hidden="true">
                            <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m5 12 4 4L19 6"/></svg>
                        </span>
                        Tồn kho của các sản phẩm đang kinh doanh đang ở mức an toàn.
                    </div>
                @endforelse
            </div>
        </section>
    </div>

    @if ($isAdministrator)
        <section class="mt-5 overflow-hidden rounded-[26px] border border-white/80 bg-white/60 p-4 shadow-[0_22px_45px_-32px_rgba(24,38,76,.5)] backdrop-blur-2xl sm:p-5">
            <div class="flex flex-wrap items-center justify-between gap-3 px-1 pb-3">
                <div>
                    <h2 class="font-extrabold tracking-tight text-[#172554]">Yêu cầu liên hệ</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Các yêu cầu mới và đang chờ phản hồi</p>
                </div>
                <a href="{{ route('admin.contact-messages.index') }}" class="shrink-0 rounded-xl border border-white bg-white/70 px-3 py-2 text-[11px] font-bold text-[#172554] transition hover:bg-white">Mở hộp thư <span aria-hidden="true">→</span></a>
            </div>
            <div class="grid gap-2 sm:grid-cols-2 xl:grid-cols-3">
                @forelse ($unresolvedContactMessages as $message)
                    <a href="{{ route('admin.contact-messages.index') }}" class="flex min-w-0 items-start justify-between gap-3 rounded-2xl border border-white/80 bg-white/45 p-3 transition hover:-translate-y-0.5 hover:bg-white/80">
                        <span class="min-w-0">
                            <strong class="block truncate text-sm font-bold text-[#172554]">{{ $message->subject }}</strong>
                            <span class="mt-1 block truncate text-xs text-slate-500">{{ $message->name }} · {{ $message->created_at->format('d/m H:i') }}</span>
                        </span>
                        <span @class([
                            'shrink-0 rounded-full px-2.5 py-1 text-[10px] font-bold',
                            'bg-amber-50 text-amber-800' => $message->status === 'new',
                            'bg-blue-50 text-blue-800' => $message->status === 'in_progress',
                        ])>{{ $message->status === 'new' ? 'Mới' : 'Đang xử lý' }}</span>
                    </a>
                @empty
                    <div class="rounded-2xl border border-dashed border-slate-200 bg-white/35 px-4 py-8 text-center text-sm text-slate-500 sm:col-span-2 xl:col-span-3">Không có yêu cầu liên hệ nào đang chờ xử lý.</div>
                @endforelse
            </div>
        </section>
    @endif

    <section class="mt-5 overflow-hidden rounded-[26px] border border-white/80 bg-white/65 p-4 shadow-[0_22px_45px_-32px_rgba(24,38,76,.5)] backdrop-blur-2xl sm:p-5">
        <div class="flex flex-col gap-4 px-1 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="font-extrabold tracking-tight text-[#172554]">Biểu đồ doanh thu gần đây</h2>
                <p class="mt-1 text-xs text-slate-500">Tuần {{ $revenueChart['weekStart'] }} – {{ $revenueChart['weekEnd'] }}</p>
            </div>
            <form method="GET" action="{{ route('admin.dashboard') }}" class="flex flex-wrap items-end gap-2">
                <label for="revenue-week-date" class="grid gap-1 text-[11px] font-semibold text-slate-600">
                    Chọn ngày trong tuần
                    <input id="revenue-week-date" name="week" type="date" value="{{ $selectedDate->format('Y-m-d') }}" class="min-h-11 rounded-xl border-slate-200 bg-white px-3 py-2 text-sm text-[#172554]">
                </label>
                <button type="submit" class="min-h-11 rounded-xl bg-[#172554] px-4 py-2 text-xs font-bold text-white transition hover:bg-blue-900">Xem tuần</button>
            </form>
        </div>

        <div class="mt-4 overflow-x-auto">
            <svg viewBox="0 0 960 292" class="h-auto min-w-[620px] w-full" role="img" aria-labelledby="revenue-chart-title revenue-chart-description">
                <title id="revenue-chart-title">Doanh thu từ thứ Hai đến Chủ nhật</title>
                <desc id="revenue-chart-description">Doanh thu theo ngày trong tuần {{ $revenueChart['weekStart'] }} đến {{ $revenueChart['weekEnd'] }}. Trục dọc thể hiện số tiền bằng đồng Việt Nam.</desc>
                <defs>
                    <linearGradient id="revenue-chart-area" x1="0" x2="0" y1="0" y2="1">
                        <stop offset="0%" stop-color="#3159d6" stop-opacity=".2"/>
                        <stop offset="100%" stop-color="#3159d6" stop-opacity=".015"/>
                    </linearGradient>
                </defs>

                <text x="98" y="13" fill="#64748b" font-size="10" font-weight="600">Doanh thu (₫)</text>
                @foreach ($revenueChart['yTicks'] as $tick)
                    <line x1="98" y1="{{ number_format($tick['y'], 2, '.', '') }}" x2="900" y2="{{ number_format($tick['y'], 2, '.', '') }}" stroke="#dbe3f0" stroke-dasharray="4 5"/>
                    <text x="86" y="{{ number_format($tick['y'] + 4, 2, '.', '') }}" fill="#64748b" font-size="10" text-anchor="end">{{ $tick['label'] }}</text>
                @endforeach

                <path d="{{ $revenueChart['areaPath'] }}" fill="url(#revenue-chart-area)"/>
                <path d="{{ $revenueChart['linePath'] }}" fill="none" stroke="#3159d6" stroke-linecap="round" stroke-linejoin="round" stroke-width="3"/>

                @foreach ($revenueChart['points'] as $point)
                    <circle cx="{{ number_format($point['x'], 2, '.', '') }}" cy="{{ number_format($point['y'], 2, '.', '') }}" r="5" fill="#fff" stroke="#3159d6" stroke-width="3">
                        <title>{{ $point['weekday'] }} {{ $point['dateLabel'] }}: {{ number_format($point['revenue'], 0, ',', '.') }}₫</title>
                    </circle>
                    <text x="{{ number_format($point['x'], 2, '.', '') }}" y="250" fill="#334155" font-size="11" font-weight="700" text-anchor="middle">{{ $point['weekday'] }}</text>
                    <text x="{{ number_format($point['x'], 2, '.', '') }}" y="268" fill="#94a3b8" font-size="10" text-anchor="middle">{{ $point['dateLabel'] }}</text>
                @endforeach
            </svg>
        </div>
        <ul class="sr-only">
            @foreach ($revenueChart['points'] as $point)
                <li>{{ $point['weekday'] }} {{ $point['dateLabel'] }}: {{ number_format($point['revenue'], 0, ',', '.') }}₫</li>
            @endforeach
        </ul>
    </section>
</div>
@endsection
