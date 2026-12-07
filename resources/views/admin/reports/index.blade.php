@extends('layouts.admin')

@section('title', 'Thống kê & Báo cáo')

@section('content')
<div class="mx-auto max-w-[1500px]">
    <header class="mb-6 px-1">
        <p class="text-xs font-bold uppercase tracking-[.18em] text-blue-700">Phân tích cửa hàng</p>
        <h1 class="mt-2 text-3xl font-black tracking-tight text-[#172554] sm:text-4xl">Thống kê &amp; Báo cáo</h1>
        <p class="mt-1.5 text-sm text-slate-500">Theo dõi doanh thu, đơn hàng, sản phẩm và giá trị kho theo kỳ.</p>
    </header>

    <form method="GET" action="{{ route('admin.reports.index') }}" class="rounded-[24px] border border-white/80 bg-white/75 p-4 shadow-[0_18px_40px_-30px_rgba(24,38,76,.45)] backdrop-blur sm:p-5">
        <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
            <label class="grid gap-1.5 text-xs font-semibold text-slate-600">
                Từ tháng
                <input type="month" name="from_month" value="{{ $filters['from_month'] }}" class="min-h-11 rounded-xl border-slate-300 bg-white px-3 py-2 text-sm text-[#172554]">
                @error('from_month')<span class="font-normal text-rose-700" role="alert">{{ $message }}</span>@enderror
            </label>
            <label class="grid gap-1.5 text-xs font-semibold text-slate-600">
                Đến tháng
                <input type="month" name="to_month" value="{{ $filters['to_month'] }}" class="min-h-11 rounded-xl border-slate-300 bg-white px-3 py-2 text-sm text-[#172554]">
                @error('to_month')<span class="font-normal text-rose-700" role="alert">{{ $message }}</span>@enderror
            </label>
            <label class="grid gap-1.5 text-xs font-semibold text-slate-600">
                Gom đơn hàng theo
                <select name="order_interval" class="min-h-11 rounded-xl border-slate-300 bg-white px-3 py-2 text-sm text-[#172554]">
                    <option value="day" @selected($filters['order_interval'] === 'day')>Ngày</option>
                    <option value="week" @selected($filters['order_interval'] === 'week')>Tuần</option>
                    <option value="month" @selected($filters['order_interval'] === 'month')>Tháng</option>
                </select>
            </label>
            <label class="grid gap-1.5 text-xs font-semibold text-slate-600">
                Ngưỡng tồn lâu ngày
                <select name="aging_days" class="min-h-11 rounded-xl border-slate-300 bg-white px-3 py-2 text-sm text-[#172554]">
                    @foreach ([30, 60, 90, 180, 365] as $days)
                        <option value="{{ $days }}" @selected($filters['aging_days'] === $days)>{{ $days }} ngày</option>
                    @endforeach
                </select>
            </label>
        </div>
        <div class="mt-4 flex flex-wrap items-center gap-2">
            <button type="submit" class="min-h-11 rounded-xl bg-[#172554] px-5 py-2.5 text-sm font-bold text-white transition hover:bg-blue-900">Áp dụng bộ lọc</button>
            <a href="{{ route('admin.reports.index') }}" class="inline-flex min-h-11 items-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">Đặt lại</a>
            <span class="text-xs text-slate-500">Tối đa 36 tháng · Tháng {{ $filters['from_month'] }} đến {{ $filters['to_month'] }}</span>
        </div>
    </form>

    <nav aria-label="Các báo cáo" class="mt-4 flex gap-2 overflow-x-auto pb-1 text-xs font-bold">
        <a href="#report-revenue" class="shrink-0 rounded-full border border-white bg-white/70 px-4 py-2.5 text-[#172554] transition hover:bg-white">Doanh thu</a>
        <a href="#report-orders" class="shrink-0 rounded-full border border-white bg-white/70 px-4 py-2.5 text-[#172554] transition hover:bg-white">Đơn hàng</a>
        <a href="#report-products" class="shrink-0 rounded-full border border-white bg-white/70 px-4 py-2.5 text-[#172554] transition hover:bg-white">Sản phẩm</a>
        <a href="#report-inventory" class="shrink-0 rounded-full border border-white bg-white/70 px-4 py-2.5 text-[#172554] transition hover:bg-white">Tồn kho</a>
    </nav>

    <section id="report-revenue" class="mt-6 scroll-mt-24">
        <div class="mb-3 px-1">
            <h2 class="text-xl font-extrabold tracking-tight text-[#172554]">Báo cáo doanh thu</h2>
            <p class="mt-1 text-xs text-slate-500">Doanh thu tính từ đơn hoàn tất theo tháng tạo đơn; tăng trưởng so với tháng liền trước.</p>
        </div>

        <div class="grid gap-3 sm:grid-cols-2 2xl:grid-cols-4">
            <article class="rounded-2xl border border-white/80 bg-white/75 p-4 shadow-sm sm:p-5">
                <p class="text-xs font-semibold text-slate-500">Tổng doanh thu</p>
                <p class="mt-2 text-2xl font-black tracking-tight text-[#172554]">{{ number_format($report['revenue']['total_revenue'], 0, ',', '.') }}₫</p>
                <p class="mt-1 text-[11px] text-slate-400">Các đơn đã hoàn tất trong kỳ</p>
            </article>
            <article class="rounded-2xl border border-white/80 bg-white/75 p-4 shadow-sm sm:p-5">
                <p class="text-xs font-semibold text-slate-500">Tổng giá trị đơn hàng</p>
                <p class="mt-2 text-2xl font-black tracking-tight text-[#172554]">{{ number_format($report['revenue']['total_order_value'], 0, ',', '.') }}₫</p>
                <p class="mt-1 text-[11px] text-slate-400">Tổng đơn ở mọi trạng thái</p>
            </article>
            <article class="rounded-2xl border border-white/80 bg-white/75 p-4 shadow-sm sm:p-5">
                <p class="text-xs font-semibold text-slate-500">Tăng trưởng doanh thu</p>
                @if ($report['revenue']['growth_rate'] !== null)
                    <p @class(['mt-2 text-2xl font-black tracking-tight', 'text-emerald-700' => $report['revenue']['growth_rate'] >= 0, 'text-rose-700' => $report['revenue']['growth_rate'] < 0])>{{ $report['revenue']['growth_rate'] > 0 ? '+' : '' }}{{ number_format($report['revenue']['growth_rate'], 1, ',', '.') }}%</p>
                    <p class="mt-1 text-[11px] text-slate-400">Tháng cuối kỳ so với tháng trước</p>
                @else
                    <p class="mt-2 text-2xl font-black tracking-tight text-slate-400">—</p>
                    <p class="mt-1 text-[11px] text-slate-400">Tháng trước chưa có doanh thu để so sánh</p>
                @endif
            </article>
            <article class="rounded-2xl border border-white/80 bg-white/75 p-4 shadow-sm sm:p-5">
                <p class="text-xs font-semibold text-slate-500">So sánh hai kỳ gần nhất</p>
                <div class="mt-2 grid grid-cols-2 gap-2">
                    <p><span class="block text-[10px] text-slate-400">Kỳ cuối</span><strong class="mt-1 block text-sm font-extrabold text-[#172554]">{{ number_format($report['revenue']['latest_revenue'], 0, ',', '.') }}₫</strong></p>
                    <p><span class="block text-[10px] text-slate-400">Kỳ trước</span><strong class="mt-1 block text-sm font-extrabold text-slate-600">{{ number_format($report['revenue']['previous_revenue'], 0, ',', '.') }}₫</strong></p>
                </div>
            </article>
        </div>

        <div class="mt-4 grid items-start gap-4 2xl:grid-cols-[minmax(0,1.2fr)_minmax(390px,.8fr)]">
            <section class="overflow-hidden rounded-2xl border border-white/80 bg-white/75 p-4 shadow-sm sm:p-5">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div><h3 class="font-extrabold text-[#172554]">Doanh thu theo tháng</h3><p class="mt-1 text-xs text-slate-500">Mỗi cột là doanh thu của một tháng.</p></div>
                    <span class="rounded-full bg-blue-50 px-3 py-1.5 text-[10px] font-bold text-blue-800">{{ count($report['revenue']['periods']) }} kỳ</span>
                </div>
                <div class="mt-4 overflow-x-auto">
                    <svg viewBox="0 0 {{ $report['revenue']['chart']['width'] }} {{ $report['revenue']['chart']['height'] }}" class="h-auto min-w-[680px] w-full" role="img" aria-labelledby="revenue-chart-title revenue-chart-desc">
                        <title id="revenue-chart-title">Doanh thu theo tháng</title>
                        <desc id="revenue-chart-desc">Biểu đồ cột doanh thu đơn hoàn tất theo tháng trong khoảng đã chọn.</desc>
                        <text x="72" y="14" fill="#64748b" font-size="10" font-weight="600">Doanh thu (₫)</text>
                        @foreach ($report['revenue']['chart']['y_ticks'] as $tick)
                            <line x1="72" y1="{{ number_format($tick['y'], 2, '.', '') }}" x2="940" y2="{{ number_format($tick['y'], 2, '.', '') }}" stroke="#dbe3f0" stroke-dasharray="4 5"/>
                            <text x="62" y="{{ number_format($tick['y'] + 4, 2, '.', '') }}" fill="#64748b" font-size="10" text-anchor="end">{{ $tick['label'] }}</text>
                        @endforeach
                        @foreach ($report['revenue']['chart']['bars'] as $bar)
                            <rect x="{{ number_format($bar['x'], 2, '.', '') }}" y="{{ number_format($bar['y'], 2, '.', '') }}" width="{{ number_format($bar['width'], 2, '.', '') }}" height="{{ number_format(max(1, $bar['height']), 2, '.', '') }}" rx="6" fill="#3159d6">
                                <title>{{ $bar['label'] }}: {{ number_format($bar['revenue'], 0, ',', '.') }}₫</title>
                            </rect>
                        @endforeach
                        @foreach ($report['revenue']['chart']['x_ticks'] as $tick)
                            <text x="{{ number_format($tick['x'], 2, '.', '') }}" y="255" fill="#475569" font-size="10" text-anchor="middle">{{ $tick['label'] }}</text>
                        @endforeach
                    </svg>
                </div>
            </section>

            <section class="overflow-hidden rounded-2xl border border-white/80 bg-white/75 shadow-sm">
                <div class="border-b border-slate-100 p-4 sm:p-5">
                    <h3 class="font-extrabold text-[#172554]">Bảng so sánh doanh thu</h3>
                    <p class="mt-1 text-xs text-slate-500">Đối chiếu doanh thu và mức thay đổi từng tháng.</p>
                </div>
                <div class="max-h-[400px] overflow-auto">
                    <table class="w-full min-w-[540px] text-left text-xs">
                        <thead class="sticky top-0 bg-slate-50 text-[10px] uppercase tracking-wide text-slate-500">
                            <tr><th class="px-4 py-3">Tháng</th><th class="px-4 py-3 text-right">Doanh thu</th><th class="px-4 py-3 text-right">So kỳ trước</th><th class="px-4 py-3 text-right">Số đơn</th></tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach (array_reverse($report['revenue']['periods']) as $period)
                                <tr class="hover:bg-blue-50/40">
                                    <td class="px-4 py-3 font-bold text-[#172554]">{{ $period['label'] }}</td>
                                    <td class="px-4 py-3 text-right font-semibold text-slate-700">{{ number_format($period['revenue'], 0, ',', '.') }}₫</td>
                                    <td @class(['px-4 py-3 text-right font-semibold', 'text-emerald-700' => $period['revenue_change'] > 0, 'text-rose-700' => $period['revenue_change'] < 0, 'text-slate-500' => $period['revenue_change'] === 0.0])>
                                        @if ($period['growth_rate'] !== null)
                                            {{ $period['growth_rate'] > 0 ? '+' : '' }}{{ number_format($period['growth_rate'], 1, ',', '.') }}%
                                        @else
                                            Mới
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right text-slate-600">{{ number_format($period['order_count']) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </section>

    <section id="report-orders" class="mt-8 scroll-mt-24">
        <div class="mb-3 px-1">
            <h2 class="text-xl font-extrabold tracking-tight text-[#172554]">Báo cáo đơn hàng</h2>
            <p class="mt-1 text-xs text-slate-500">Tỷ lệ tính trên tổng đơn được tạo trong kỳ đã chọn.</p>
        </div>
        <div class="grid gap-3 sm:grid-cols-2 2xl:grid-cols-4">
            <article class="rounded-2xl border border-white/80 bg-white/75 p-4 shadow-sm sm:p-5"><p class="text-xs font-semibold text-slate-500">Tổng đơn hàng</p><p class="mt-2 text-3xl font-black text-[#172554]">{{ number_format($report['orders']['total']) }}</p></article>
            <article class="rounded-2xl border border-white/80 bg-white/75 p-4 shadow-sm sm:p-5"><p class="text-xs font-semibold text-slate-500">Tỷ lệ hoàn thành</p><p class="mt-2 text-3xl font-black text-emerald-700">{{ number_format($report['orders']['completion_rate'], 1, ',', '.') }}%</p><p class="mt-1 text-[11px] text-slate-400">{{ number_format($report['orders']['completed']) }} đơn</p></article>
            <article class="rounded-2xl border border-white/80 bg-white/75 p-4 shadow-sm sm:p-5"><p class="text-xs font-semibold text-slate-500">Tỷ lệ hủy đơn</p><p class="mt-2 text-3xl font-black text-rose-700">{{ number_format($report['orders']['cancellation_rate'], 1, ',', '.') }}%</p><p class="mt-1 text-[11px] text-slate-400">{{ number_format($report['orders']['cancelled']) }} đơn</p></article>
            <article class="rounded-2xl border border-white/80 bg-white/75 p-4 shadow-sm sm:p-5"><p class="text-xs font-semibold text-slate-500">Tỷ lệ hoàn trả</p><p class="mt-2 text-3xl font-black text-amber-700">{{ number_format($report['orders']['return_rate'], 1, ',', '.') }}%</p><p class="mt-1 text-[11px] text-slate-400">{{ number_format($report['orders']['returned']) }} đơn đang hoặc đã hoàn</p></article>
        </div>

        <div class="mt-4 grid items-start gap-4 2xl:grid-cols-[minmax(340px,.75fr)_minmax(0,1.25fr)]">
            <section class="rounded-2xl border border-white/80 bg-white/75 p-4 shadow-sm sm:p-5">
                <h3 class="font-extrabold text-[#172554]">Cơ cấu trạng thái đơn</h3>
                <p class="mt-1 text-xs text-slate-500">Ba tỷ lệ được tính trên tổng đơn; phần nền là đơn đang xử lý hoặc trạng thái khác.</p>
                <div class="mt-4 flex flex-col items-center gap-5 sm:flex-row sm:items-center">
                    <svg viewBox="0 0 240 240" class="size-52 shrink-0" role="img" aria-labelledby="order-pie-title">
                        <title id="order-pie-title">Cơ cấu trạng thái của {{ number_format($report['orders']['total']) }} đơn hàng</title>
                        <circle cx="120" cy="120" r="76" fill="none" stroke="#e2e8f0" stroke-width="28"/>
                        @foreach ($report['orders']['distribution'] as $segment)
                            @if ($segment['value'] > 0)
                                <circle cx="120" cy="120" r="76" fill="none" stroke="{{ $segment['color'] }}" stroke-width="28" stroke-dasharray="{{ $segment['dasharray'] }}" stroke-dashoffset="{{ $segment['dashoffset'] }}" transform="rotate(-90 120 120)">
                                    <title>{{ $segment['label'] }}: {{ number_format($segment['value']) }} đơn · {{ number_format($segment['percent'], 1, ',', '.') }}%</title>
                                </circle>
                            @endif
                        @endforeach
                        <text x="120" y="116" fill="#64748b" font-size="11" text-anchor="middle">Tổng đơn</text>
                        <text x="120" y="142" fill="#172554" font-size="23" font-weight="800" text-anchor="middle">{{ number_format($report['orders']['total']) }}</text>
                    </svg>
                    <ul class="grid w-full gap-3">
                        @foreach ($report['orders']['distribution'] as $segment)
                            <li class="flex items-center justify-between gap-3 text-xs">
                                <span class="flex min-w-0 items-center gap-2"><span class="size-2.5 shrink-0 rounded-full" style="background-color: {{ $segment['color'] }}"></span><span class="truncate text-slate-600">{{ $segment['label'] }}</span></span>
                                <strong class="shrink-0 text-[#172554]">{{ number_format($segment['value']) }} <span class="font-medium text-slate-400">({{ number_format($segment['percent'], 1, ',', '.') }}%)</span></strong>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </section>

            <section class="overflow-hidden rounded-2xl border border-white/80 bg-white/75 p-4 shadow-sm sm:p-5">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div><h3 class="font-extrabold text-[#172554]">Số đơn hàng theo {{ ['day' => 'ngày', 'week' => 'tuần', 'month' => 'tháng'][$report['orders']['trend_chart']['interval']] }}</h3><p class="mt-1 text-xs text-slate-500">Có thể đổi cách nhóm ở bộ lọc đầu trang.</p></div>
                    <span class="rounded-full bg-slate-100 px-3 py-1.5 text-[10px] font-bold text-slate-600">{{ count($report['orders']['trend_chart']['points']) }} mốc</span>
                </div>
                <div class="mt-4 overflow-x-auto">
                    <svg viewBox="0 0 {{ $report['orders']['trend_chart']['width'] }} {{ $report['orders']['trend_chart']['height'] }}" class="h-auto min-w-[680px] w-full" role="img" aria-labelledby="orders-trend-title orders-trend-desc">
                        <title id="orders-trend-title">Số đơn hàng theo thời gian</title>
                        <desc id="orders-trend-desc">Số đơn hàng được tạo theo {{ ['day' => 'ngày', 'week' => 'tuần', 'month' => 'tháng'][$report['orders']['trend_chart']['interval']] }} trong kỳ được chọn.</desc>
                        <text x="72" y="14" fill="#64748b" font-size="10" font-weight="600">Số đơn</text>
                        @foreach ($report['orders']['trend_chart']['y_ticks'] as $tick)
                            <line x1="72" y1="{{ number_format($tick['y'], 2, '.', '') }}" x2="940" y2="{{ number_format($tick['y'], 2, '.', '') }}" stroke="#dbe3f0" stroke-dasharray="4 5"/>
                            <text x="62" y="{{ number_format($tick['y'] + 4, 2, '.', '') }}" fill="#64748b" font-size="10" text-anchor="end">{{ $tick['label'] }}</text>
                        @endforeach
                        <path d="{{ $report['orders']['trend_chart']['line_path'] }}" fill="none" stroke="#16834a" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"/>
                        @foreach ($report['orders']['trend_chart']['points'] as $point)
                            <circle cx="{{ number_format($point['x'], 2, '.', '') }}" cy="{{ number_format($point['y'], 2, '.', '') }}" r="{{ count($report['orders']['trend_chart']['points']) > 60 ? 2 : 4 }}" fill="#fff" stroke="#16834a" stroke-width="2"><title>{{ $point['label'] }}: {{ number_format($point['count']) }} đơn</title></circle>
                        @endforeach
                        @foreach ($report['orders']['trend_chart']['x_ticks'] as $tick)
                            <text x="{{ number_format($tick['x'], 2, '.', '') }}" y="258" fill="#64748b" font-size="9" text-anchor="middle">{{ $tick['label'] }}</text>
                        @endforeach
                    </svg>
                </div>
            </section>
        </div>
    </section>

    <section id="report-products" class="mt-8 scroll-mt-24">
        <div class="mb-3 px-1">
            <h2 class="text-xl font-extrabold tracking-tight text-[#172554]">Báo cáo sản phẩm</h2>
            <p class="mt-1 text-xs text-slate-500">Số lượng bán và doanh thu sản phẩm tính từ đơn hoàn tất trong kỳ.</p>
        </div>
        <div class="grid gap-3 sm:grid-cols-2 2xl:grid-cols-4">
            <article class="rounded-2xl border border-white/80 bg-white/75 p-4 shadow-sm sm:p-5"><p class="text-xs font-semibold text-slate-500">Sản phẩm bán chạy nhất</p>@if ($report['products']['best_selling'])<p class="mt-2 truncate text-sm font-extrabold text-[#172554]">{{ $report['products']['best_selling']['name'] }}</p><p class="mt-1 text-xs font-bold text-emerald-700">{{ number_format($report['products']['best_selling']['quantity_sold']) }} sản phẩm</p>@else<p class="mt-2 text-sm font-bold text-slate-400">Chưa có dữ liệu bán</p>@endif</article>
            <article class="rounded-2xl border border-white/80 bg-white/75 p-4 shadow-sm sm:p-5"><p class="text-xs font-semibold text-slate-500">Doanh thu cao nhất</p>@if ($report['products']['highest_revenue'])<p class="mt-2 truncate text-sm font-extrabold text-[#172554]">{{ $report['products']['highest_revenue']['name'] }}</p><p class="mt-1 text-xs font-bold text-blue-700">{{ number_format($report['products']['highest_revenue']['revenue'], 0, ',', '.') }}₫</p>@else<p class="mt-2 text-sm font-bold text-slate-400">Chưa có dữ liệu bán</p>@endif</article>
            <article class="rounded-2xl border border-white/80 bg-white/75 p-4 shadow-sm sm:p-5"><p class="text-xs font-semibold text-slate-500">Sản phẩm bán chậm</p>@if ($report['products']['slow_selling'])<p class="mt-2 truncate text-sm font-extrabold text-[#172554]">{{ $report['products']['slow_selling']['name'] }}</p><p class="mt-1 text-xs font-bold text-amber-700">{{ number_format($report['products']['slow_selling']['quantity_sold']) }} sản phẩm trong kỳ</p>@else<p class="mt-2 text-sm font-bold text-slate-400">Chưa có mặt hàng khả dụng</p>@endif</article>
            <article class="rounded-2xl border border-white/80 bg-white/75 p-4 shadow-sm sm:p-5"><p class="text-xs font-semibold text-slate-500">Lượng hàng nhập / xuất</p><div class="mt-2 flex items-end justify-between gap-2"><p><span class="block text-[10px] text-slate-400">Nhập</span><strong class="text-lg font-black text-emerald-700">{{ number_format($report['inventory']['incoming_quantity']) }}</strong></p><p class="text-right"><span class="block text-[10px] text-slate-400">Xuất</span><strong class="text-lg font-black text-rose-700">{{ number_format($report['inventory']['outgoing_quantity']) }}</strong></p></div></article>
        </div>

        <section class="mt-4 overflow-hidden rounded-2xl border border-white/80 bg-white/75 p-4 shadow-sm sm:p-5">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div><h3 class="font-extrabold text-[#172554]">Số lượng bán theo tất cả sản phẩm</h3><p class="mt-1 text-xs text-slate-500">Trục dọc là số lượng bán; rê chuột lên cột để xem tên sản phẩm và số lượng.</p></div>
                <span class="rounded-full bg-blue-50 px-3 py-1.5 text-[10px] font-bold text-blue-800">{{ count($report['products']['chart']['products']) }} sản phẩm</span>
            </div>
            @if ($report['products']['chart']['has_products'])
                <div class="mt-4 max-h-[520px] overflow-auto">
                    <svg viewBox="0 0 {{ $report['products']['chart']['width'] }} {{ $report['products']['chart']['height'] }}" style="min-width: {{ $report['products']['chart']['width'] }}px" class="h-auto" role="img" aria-labelledby="product-chart-title product-chart-desc">
                        <title id="product-chart-title">Số lượng đã bán theo sản phẩm</title>
                        <desc id="product-chart-desc">Biểu đồ cột đứng gồm tất cả sản phẩm. Trục tung hiển thị số lượng bán trong kỳ.</desc>
                        <text x="8" y="14" fill="#64748b" font-size="10" font-weight="600">Số lượng</text>
                        @foreach ($report['products']['chart']['y_ticks'] as $tick)
                            <line x1="74" y1="{{ number_format($tick['y'], 2, '.', '') }}" x2="{{ $report['products']['chart']['width'] - 28 }}" y2="{{ number_format($tick['y'], 2, '.', '') }}" stroke="#dbe3f0" stroke-dasharray="4 5"/>
                            <text x="64" y="{{ number_format($tick['y'] + 4, 2, '.', '') }}" fill="#64748b" font-size="10" text-anchor="end">{{ $tick['label'] }}</text>
                        @endforeach
                        @foreach ($report['products']['chart']['products'] as $product)
                            <rect x="{{ number_format($product['x'], 2, '.', '') }}" y="{{ number_format($product['y'], 2, '.', '') }}" width="{{ number_format($product['bar_width'], 2, '.', '') }}" height="{{ number_format(max(1, $product['bar_height']), 2, '.', '') }}" rx="4" fill="#3159d6"><title>{{ $product['name'] }} · {{ number_format($product['quantity_sold']) }} sản phẩm</title></rect>
                            <text x="{{ number_format($product['x'] + ($product['bar_width'] / 2), 2, '.', '') }}" y="270" transform="rotate(-55 {{ number_format($product['x'] + ($product['bar_width'] / 2), 2, '.', '') }} 270)" fill="#475569" font-size="9" text-anchor="end">{{ $product['label'] }}</text>
                        @endforeach
                    </svg>
                </div>
            @else
                <div class="mt-4 rounded-xl border border-dashed border-slate-200 bg-slate-50/70 px-4 py-10 text-center text-sm text-slate-500">Chưa có sản phẩm để lập biểu đồ.</div>
            @endif
        </section>

        <section class="mt-4 overflow-hidden rounded-2xl border border-white/80 bg-white/75 shadow-sm">
            <div class="border-b border-slate-100 p-4 sm:p-5">
                <h3 class="font-extrabold text-[#172554]">Những sản phẩm nổi bật</h3>
                <p class="mt-1 text-xs text-slate-500">Xếp theo doanh thu sản phẩm trong kỳ đã chọn.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[600px] text-left text-sm">
                    <thead class="bg-slate-50 text-[10px] uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-3">Sản phẩm</th><th class="px-5 py-3 text-right">Số lượng bán</th><th class="px-5 py-3 text-right">Doanh thu</th></tr></thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($report['products']['featured'] as $product)
                            <tr class="hover:bg-blue-50/35"><td class="px-5 py-3"><strong class="block text-sm font-bold text-[#172554]">{{ $product['name'] }}</strong><span class="mt-0.5 block font-mono text-[10px] text-slate-400">{{ $product['sku'] }}</span></td><td class="px-5 py-3 text-right font-semibold text-slate-700">{{ number_format($product['quantity_sold']) }}</td><td class="px-5 py-3 text-right font-extrabold text-[#172554]">{{ number_format($product['revenue'], 0, ',', '.') }}₫</td></tr>
                        @empty
                            <tr><td colspan="3" class="px-5 py-10 text-center text-sm text-slate-500">Chưa có sản phẩm bán hoàn tất trong kỳ.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </section>

    <section id="report-inventory" class="mt-8 scroll-mt-24">
        <div class="mb-3 px-1">
            <h2 class="text-xl font-extrabold tracking-tight text-[#172554]">Báo cáo tồn kho</h2>
            <p class="mt-1 text-xs text-slate-500">Số dư kho hiện tại; lượng nhập và xuất ở trên được lọc theo kỳ báo cáo.</p>
        </div>
        <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-5">
            <article class="rounded-2xl border border-white/80 bg-white/75 p-4 shadow-sm sm:p-5"><p class="text-xs font-semibold text-slate-500">Tổng số sản phẩm</p><p class="mt-2 text-3xl font-black text-[#172554]">{{ number_format($report['inventory']['product_count']) }}</p><p class="mt-1 text-[11px] text-slate-400">{{ number_format($report['inventory']['stock_units']) }} đơn vị đang có</p></article>
            <article class="rounded-2xl border border-white/80 bg-white/75 p-4 shadow-sm sm:p-5"><p class="text-xs font-semibold text-slate-500">Giá trị tồn kho</p><p class="mt-2 text-2xl font-black tracking-tight text-[#172554]">{{ number_format($report['inventory']['inventory_value'], 0, ',', '.') }}₫</p><p class="mt-1 text-[11px] text-slate-400">Theo giá vốn bình quân hiện tại</p></article>
            <article class="rounded-2xl border border-white/80 bg-white/75 p-4 shadow-sm sm:p-5"><p class="text-xs font-semibold text-slate-500">Sản phẩm hết hàng</p><p class="mt-2 text-3xl font-black text-rose-700">{{ number_format($report['inventory']['out_of_stock']) }}</p><p class="mt-1 text-[11px] text-slate-400">Không còn số lượng khả dụng</p></article>
            <article class="rounded-2xl border border-white/80 bg-white/75 p-4 shadow-sm sm:p-5"><p class="text-xs font-semibold text-slate-500">Sản phẩm tồn thấp</p><p class="mt-2 text-3xl font-black text-amber-700">{{ number_format($report['inventory']['low_stock']) }}</p><p class="mt-1 text-[11px] text-slate-400">Dưới mức tồn tối thiểu</p></article>
            <article class="rounded-2xl border border-white/80 bg-white/75 p-4 shadow-sm sm:p-5"><p class="text-xs font-semibold text-slate-500">Tồn kho lâu ngày</p><p class="mt-2 text-3xl font-black text-[#172554]">{{ number_format($report['inventory']['aged_product_count']) }}</p><p class="mt-1 text-[11px] text-slate-400">Không có biến động {{ $report['inventory']['aging_days'] }} ngày</p></article>
        </div>

        @if ($report['inventory']['unvalued_products'] > 0)
            <div class="mt-4 flex flex-col gap-2 rounded-2xl border border-amber-200 bg-amber-50/85 px-4 py-3 text-xs text-amber-950 sm:flex-row sm:items-center sm:justify-between">
                <p><strong>{{ number_format($report['inventory']['unvalued_products']) }} sản phẩm còn tồn chưa có giá nhập.</strong> Giá trị phía trên chỉ cộng các sản phẩm đã được định giá.</p>
                <a href="{{ route('admin.products.index') }}" class="shrink-0 font-bold underline decoration-amber-400 underline-offset-2">Cập nhật giá nhập</a>
            </div>
        @endif

        <section class="mt-4 overflow-hidden rounded-2xl border border-white/80 bg-white/75 shadow-sm">
            <div class="border-b border-slate-100 p-4 sm:p-5">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div><h3 class="font-extrabold text-[#172554]">Sản phẩm tồn kho lâu ngày</h3><p class="mt-1 text-xs text-slate-500">Tính từ lần nhập, xuất, tồn đầu kỳ hoặc điều chỉnh kho gần nhất.</p></div>
                    <span class="rounded-full bg-amber-50 px-3 py-1.5 text-[10px] font-bold text-amber-800">Ngưỡng {{ $report['inventory']['aging_days'] }} ngày</span>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-left text-sm">
                    <thead class="bg-slate-50 text-[10px] uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-3">Sản phẩm</th><th class="px-5 py-3 text-right">Tồn thực tế</th><th class="px-5 py-3 text-right">Khả dụng</th><th class="px-5 py-3">Biến động gần nhất</th><th class="px-5 py-3 text-right">Ngày không biến động</th></tr></thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($report['inventory']['aged_products'] as $product)
                            <tr class="hover:bg-amber-50/30"><td class="px-5 py-3"><strong class="block text-sm font-bold text-[#172554]">{{ $product['name'] }}</strong><span class="mt-0.5 block font-mono text-[10px] text-slate-400">{{ $product['sku'] }}</span></td><td class="px-5 py-3 text-right font-semibold text-slate-700">{{ number_format($product['stock']) }}</td><td class="px-5 py-3 text-right text-slate-600">{{ number_format($product['available_stock']) }}</td><td class="px-5 py-3 text-xs text-slate-600">{{ $product['last_activity'] }}</td><td class="px-5 py-3 text-right font-bold text-amber-800">{{ number_format($product['days_since_activity']) }}</td></tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-10 text-center text-sm text-slate-500">Không có sản phẩm tồn kho nào vượt ngưỡng {{ $report['inventory']['aging_days'] }} ngày.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </section>
</div>
@endsection
