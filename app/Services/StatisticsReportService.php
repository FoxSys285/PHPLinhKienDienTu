<?php

namespace App\Services;

use App\Models\InventoryMovement;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class StatisticsReportService
{
    /**
     * @return array{
     *     revenue: array<string, mixed>,
     *     orders: array<string, mixed>,
     *     products: array<string, mixed>,
     *     inventory: array<string, mixed>
     * }
     */
    public function build(Carbon $fromMonth, Carbon $toMonth, string $orderInterval, int $agingDays): array
    {
        $orderData = $this->monthlyOrderData($fromMonth, $toMonth);
        $revenueChart = $this->buildRevenueChart($orderData['periods']);
        $orderData['revenue_chart'] = $revenueChart;

        $orderSummary = $this->buildOrderSummary($orderData['status_counts'], $orderData['total_orders']);
        $orderSummary['trend_chart'] = $this->buildOrderTrendChart(
            $orderData['daily_orders'],
            $fromMonth,
            $toMonth,
            $orderInterval,
        );

        $productData = $this->productReport($fromMonth, $toMonth, $agingDays);
        $inventoryData = $this->inventoryReport($fromMonth, $toMonth, $agingDays, $productData['aged_products']);

        return [
            'revenue' => [
                'total_revenue' => $orderData['total_revenue'],
                'total_order_value' => $orderData['total_order_value'],
                'growth_rate' => $orderData['growth_rate'],
                'latest_revenue' => $orderData['latest_revenue'],
                'previous_revenue' => $orderData['previous_revenue'],
                'periods' => $orderData['periods'],
                'chart' => $revenueChart,
            ],
            'orders' => $orderSummary,
            'products' => $productData,
            'inventory' => $inventoryData,
        ];
    }

    /**
     * @return array{
     *     periods: list<array{month: string, label: string, revenue: float, order_value: float, order_count: int, growth_rate: float|null, revenue_change: float}>,
     *     total_revenue: float,
     *     total_order_value: float,
     *     total_orders: int,
     *     growth_rate: float|null,
     *     latest_revenue: float,
     *     previous_revenue: float,
     *     status_counts: array<string, int>,
     *     daily_orders: array<string, int>
     * }
     */
    private function monthlyOrderData(Carbon $fromMonth, Carbon $toMonth): array
    {
        $comparisonStart = $fromMonth->copy()->subMonth()->startOfMonth();
        $rangeStart = $fromMonth->copy()->startOfMonth();
        $rangeEnd = $toMonth->copy()->endOfMonth();
        $dailyRows = Order::query()
            ->whereBetween('created_at', [$comparisonStart, $rangeEnd])
            ->selectRaw('DATE(created_at) as report_date, status, COUNT(*) as order_count, SUM(total) as order_value')
            ->groupByRaw('DATE(created_at), status')
            ->orderBy('report_date')
            ->get();

        $monthlyTotals = [];
        $monthCursor = $comparisonStart->copy();
        while ($monthCursor->lte($toMonth)) {
            $monthlyTotals[$monthCursor->format('Y-m')] = [
                'revenue' => 0.0,
                'order_value' => 0.0,
                'order_count' => 0,
            ];
            $monthCursor->addMonth();
        }

        $statusCounts = [];
        $dailyOrders = [];
        foreach ($dailyRows as $row) {
            $date = Carbon::parse((string) $row->report_date);
            $monthKey = $date->format('Y-m');
            $status = (string) $row->status;
            $orderCount = (int) $row->order_count;
            $orderValue = (float) $row->order_value;

            $monthlyTotals[$monthKey]['order_count'] += $orderCount;
            $monthlyTotals[$monthKey]['order_value'] += $orderValue;

            if ($status === 'completed') {
                $monthlyTotals[$monthKey]['revenue'] += $orderValue;
            }

            if ($date->lt($rangeStart) || $date->gt($rangeEnd)) {
                continue;
            }

            $statusCounts[$status] = ($statusCounts[$status] ?? 0) + $orderCount;
            $dailyOrders[$date->toDateString()] = ($dailyOrders[$date->toDateString()] ?? 0) + $orderCount;
        }

        ksort($dailyOrders);
        $periods = [];
        $monthCursor = $rangeStart->copy();
        $totalRevenue = 0.0;
        $totalOrderValue = 0.0;
        $totalOrders = 0;

        while ($monthCursor->lte($toMonth)) {
            $monthKey = $monthCursor->format('Y-m');
            $previousKey = $monthCursor->copy()->subMonth()->format('Y-m');
            $period = $monthlyTotals[$monthKey];
            $previousRevenue = (float) ($monthlyTotals[$previousKey]['revenue'] ?? 0);
            $growthRate = $previousRevenue > 0
                ? round((($period['revenue'] - $previousRevenue) / $previousRevenue) * 100, 1)
                : ($period['revenue'] > 0 ? null : 0.0);

            $periods[] = [
                'month' => $monthKey,
                'label' => $monthCursor->format('m/Y'),
                'revenue' => (float) $period['revenue'],
                'order_value' => (float) $period['order_value'],
                'order_count' => (int) $period['order_count'],
                'growth_rate' => $growthRate,
                'revenue_change' => (float) $period['revenue'] - $previousRevenue,
            ];
            $totalRevenue += (float) $period['revenue'];
            $totalOrderValue += (float) $period['order_value'];
            $totalOrders += (int) $period['order_count'];
            $monthCursor->addMonth();
        }

        $latestPeriod = $periods[array_key_last($periods)];
        $previousPeriodKey = $toMonth->copy()->subMonth()->format('Y-m');
        $previousRevenue = (float) ($monthlyTotals[$previousPeriodKey]['revenue'] ?? 0);

        return [
            'periods' => $periods,
            'total_revenue' => $totalRevenue,
            'total_order_value' => $totalOrderValue,
            'total_orders' => $totalOrders,
            'growth_rate' => $previousRevenue > 0
                ? round((($latestPeriod['revenue'] - $previousRevenue) / $previousRevenue) * 100, 1)
                : ($latestPeriod['revenue'] > 0 ? null : 0.0),
            'latest_revenue' => (float) $latestPeriod['revenue'],
            'previous_revenue' => $previousRevenue,
            'status_counts' => $statusCounts,
            'daily_orders' => $dailyOrders,
        ];
    }

    /**
     * @param  list<array{month: string, label: string, revenue: float, order_value: float, order_count: int, growth_rate: float|null, revenue_change: float}>  $periods
     * @return array{width: int, height: int, bars: list<array{x: float, y: float, width: float, height: float, revenue: float, label: string}>, y_ticks: list<array{y: float, label: string, value: float}>, x_ticks: list<array{x: float, label: string}>}
     */
    private function buildRevenueChart(array $periods): array
    {
        $chartWidth = 960;
        $chartHeight = 310;
        $plotLeft = 72.0;
        $plotRight = 940.0;
        $plotTop = 24.0;
        $plotBottom = 232.0;
        $plotHeight = $plotBottom - $plotTop;
        $plotWidth = $plotRight - $plotLeft;
        $maximumRevenue = max(array_column($periods, 'revenue'));
        $step = $this->currencyAxisStep($maximumRevenue);
        $axisMaximum = max($step * 4, ceil($maximumRevenue / $step) * $step);
        $slotWidth = $plotWidth / max(1, count($periods));
        $barWidth = min(36.0, max(12.0, $slotWidth * 0.56));
        $bars = [];
        $xTicks = [];

        foreach ($periods as $index => $period) {
            $x = $plotLeft + ($slotWidth * $index) + (($slotWidth - $barWidth) / 2);
            $barHeight = ((float) $period['revenue'] / $axisMaximum) * $plotHeight;
            $bars[] = [
                'x' => $x,
                'y' => $plotBottom - $barHeight,
                'width' => $barWidth,
                'height' => $barHeight,
                'revenue' => (float) $period['revenue'],
                'label' => $period['label'],
            ];

            if (count($periods) <= 14 || $index % (int) ceil(count($periods) / 12) === 0 || $index === array_key_last($periods)) {
                $xTicks[] = [
                    'x' => $plotLeft + ($slotWidth * $index) + ($slotWidth / 2),
                    'label' => $period['label'],
                ];
            }
        }

        $yTicks = [];
        foreach (range(0, 4) as $index) {
            $value = $step * $index;
            $yTicks[] = [
                'y' => $plotBottom - ($value / $axisMaximum * $plotHeight),
                'label' => $this->formatCompactCurrency($value),
                'value' => $value,
            ];
        }

        return [
            'width' => $chartWidth,
            'height' => $chartHeight,
            'bars' => $bars,
            'y_ticks' => $yTicks,
            'x_ticks' => $xTicks,
        ];
    }

    /** @param array<string, int> $statusCounts
     * @return array<string, mixed>
     */
    private function buildOrderSummary(array $statusCounts, int $totalOrders): array
    {
        $completed = $statusCounts['completed'] ?? 0;
        $cancelled = $statusCounts['cancelled'] ?? 0;
        $returned = ($statusCounts['returning'] ?? 0) + ($statusCounts['returned'] ?? 0);
        $distribution = [
            ['label' => 'Hoàn thành', 'value' => $completed, 'color' => '#16834a'],
            ['label' => 'Hủy đơn', 'value' => $cancelled, 'color' => '#d14343'],
            ['label' => 'Hoàn trả', 'value' => $returned, 'color' => '#c27816'],
        ];
        $circumference = 2 * M_PI * 76;
        $offset = 0.0;
        foreach ($distribution as &$segment) {
            $length = $totalOrders > 0 ? $circumference * $segment['value'] / $totalOrders : 0.0;
            $segment['percent'] = $totalOrders > 0 ? round(($segment['value'] / $totalOrders) * 100, 1) : 0.0;
            $segment['dasharray'] = sprintf('%.2f %.2f', $length, $circumference - $length);
            $segment['dashoffset'] = sprintf('%.2f', -$offset);
            $offset += $length;
        }
        unset($segment);

        return [
            'total' => $totalOrders,
            'completed' => $completed,
            'cancelled' => $cancelled,
            'returned' => $returned,
            'completion_rate' => $this->percentage($completed, $totalOrders),
            'cancellation_rate' => $this->percentage($cancelled, $totalOrders),
            'return_rate' => $this->percentage($returned, $totalOrders),
            'distribution' => $distribution,
        ];
    }

    /**
     * @param  array<string, int>  $dailyOrders
     * @return array{interval: string, width: int, height: int, line_path: string, points: list<array{x: float, y: float, count: int, label: string}>, y_ticks: list<array{y: float, label: string, value: int}>, x_ticks: list<array{x: float, label: string}>}
     */
    private function buildOrderTrendChart(array $dailyOrders, Carbon $fromMonth, Carbon $toMonth, string $interval): array
    {
        $rangeStart = $fromMonth->copy()->startOfMonth();
        $rangeEnd = $toMonth->copy()->endOfMonth();
        $buckets = [];

        if ($interval === 'day') {
            $cursor = $rangeStart->copy();
            while ($cursor->lte($rangeEnd)) {
                $key = $cursor->toDateString();
                $buckets[] = ['key' => $key, 'label' => $cursor->format('d/m'), 'count' => $dailyOrders[$key] ?? 0];
                $cursor->addDay();
            }
        } elseif ($interval === 'week') {
            $cursor = $rangeStart->copy()->startOfWeek(Carbon::MONDAY);
            $lastWeek = $rangeEnd->copy()->startOfWeek(Carbon::MONDAY);
            while ($cursor->lte($lastWeek)) {
                $key = $cursor->toDateString();
                $buckets[] = ['key' => $key, 'label' => $cursor->format('d/m'), 'count' => 0];
                $cursor->addWeek();
            }

            foreach ($dailyOrders as $date => $count) {
                $key = Carbon::parse($date)->startOfWeek(Carbon::MONDAY)->toDateString();
                foreach ($buckets as &$bucket) {
                    if ($bucket['key'] === $key) {
                        $bucket['count'] += $count;
                        break;
                    }
                }
                unset($bucket);
            }
        } else {
            $cursor = $rangeStart->copy();
            while ($cursor->lte($toMonth)) {
                $key = $cursor->format('Y-m');
                $buckets[] = ['key' => $key, 'label' => $cursor->format('m/Y'), 'count' => 0];
                $cursor->addMonth();
            }

            foreach ($dailyOrders as $date => $count) {
                $key = Carbon::parse($date)->format('Y-m');
                foreach ($buckets as &$bucket) {
                    if ($bucket['key'] === $key) {
                        $bucket['count'] += $count;
                        break;
                    }
                }
                unset($bucket);
            }
        }

        $chartWidth = 960;
        $chartHeight = 310;
        $plotLeft = 72.0;
        $plotRight = 940.0;
        $plotTop = 24.0;
        $plotBottom = 232.0;
        $plotHeight = $plotBottom - $plotTop;
        $plotWidth = $plotRight - $plotLeft;
        $maximumOrders = max(array_column($buckets, 'count') ?: [0]);
        $step = max(1, (int) ceil($maximumOrders / 4));
        $axisMaximum = max($step * 4, (int) (ceil($maximumOrders / $step) * $step));
        $points = [];
        $lineSegments = [];
        $xTicks = [];
        $count = count($buckets);
        $labelStride = max(1, (int) ceil($count / 9));

        foreach ($buckets as $index => $bucket) {
            $x = $count > 1 ? $plotLeft + ($plotWidth * $index / ($count - 1)) : $plotLeft + ($plotWidth / 2);
            $y = $plotBottom - ($bucket['count'] / $axisMaximum * $plotHeight);
            $points[] = [
                'x' => $x,
                'y' => $y,
                'count' => (int) $bucket['count'],
                'label' => (string) $bucket['label'],
            ];
            $lineSegments[] = sprintf('%s %.2f %.2f', $index === 0 ? 'M' : 'L', $x, $y);

            if ($index % $labelStride === 0 || $index === $count - 1) {
                $xTicks[] = ['x' => $x, 'label' => (string) $bucket['label']];
            }
        }

        $yTicks = [];
        foreach (range(0, 4) as $index) {
            $value = $step * $index;
            $yTicks[] = [
                'y' => $plotBottom - ($value / $axisMaximum * $plotHeight),
                'label' => number_format($value),
                'value' => $value,
            ];
        }

        return [
            'interval' => $interval,
            'width' => $chartWidth,
            'height' => $chartHeight,
            'line_path' => implode(' ', $lineSegments),
            'points' => $points,
            'y_ticks' => $yTicks,
            'x_ticks' => $xTicks,
        ];
    }

    /** @return array<string, mixed> */
    private function productReport(Carbon $fromMonth, Carbon $toMonth, int $agingDays): array
    {
        $rangeStart = $fromMonth->copy()->startOfMonth();
        $rangeEnd = $toMonth->copy()->endOfMonth();
        $salesByProduct = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.status', 'completed')
            ->whereBetween('orders.created_at', [$rangeStart, $rangeEnd])
            ->whereNotNull('order_items.product_id')
            ->select('order_items.product_id')
            ->selectRaw('SUM(order_items.quantity) as quantity_sold, SUM(order_items.line_total) as revenue')
            ->groupBy('order_items.product_id')
            ->get()
            ->keyBy('product_id');

        $products = Product::query()
            ->select(['id', 'name', 'sku', 'stock', 'reserved_stock', 'cost_price', 'is_active', 'created_at'])
            ->withMax([
                'inventoryMovements as last_stock_movement_at' => fn (Builder $query): Builder => $query->whereIn('type', ['opening', 'in', 'out', 'adjustment']),
            ], 'created_at')
            ->orderBy('name')
            ->get();

        $productRows = $products->map(function (Product $product) use ($salesByProduct): array {
            $sales = $salesByProduct->get($product->getKey());
            $lastActivity = Carbon::parse($product->last_stock_movement_at ?? $product->created_at);

            return [
                'id' => (int) $product->getKey(),
                'name' => (string) $product->name,
                'sku' => (string) $product->sku,
                'is_active' => (bool) $product->is_active,
                'stock' => (int) $product->stock,
                'available_stock' => $product->availableStock(),
                'quantity_sold' => (int) ($sales?->quantity_sold ?? 0),
                'revenue' => (float) ($sales?->revenue ?? 0),
                'days_since_activity' => (int) $lastActivity->diffInDays(now()),
                'last_activity' => $lastActivity->format('d/m/Y'),
            ];
        })->values();

        $agedProducts = $productRows
            ->filter(fn (array $product): bool => $product['stock'] > 0 && $product['days_since_activity'] >= $agingDays)
            ->sortByDesc('days_since_activity')
            ->values();
        $bestSellingProduct = $productRows->where('quantity_sold', '>', 0)->sortByDesc('quantity_sold')->first();
        $highestRevenueProduct = $productRows->where('revenue', '>', 0)->sortByDesc('revenue')->first();
        $slowSellingProduct = $productRows
            ->where('is_active', true)
            ->where('available_stock', '>', 0)
            ->sortBy('quantity_sold')
            ->first();
        $featuredProducts = $productRows
            ->where('quantity_sold', '>', 0)
            ->sortByDesc('revenue')
            ->take(8)
            ->values();

        return [
            'chart' => $this->buildProductChart($productRows),
            'featured' => $featuredProducts,
            'best_selling' => $bestSellingProduct,
            'highest_revenue' => $highestRevenueProduct,
            'slow_selling' => $slowSellingProduct,
            'aged_products' => $agedProducts,
            'aged_product_count' => $agedProducts->count(),
            'aging_days' => $agingDays,
        ];
    }

    /** @param Collection<int, array<string, mixed>> $products
     * @return array{width: int, height: int, products: list<array<string, mixed>>, y_ticks: list<array{y: float, label: string, value: int}>, has_products: bool}
     */
    private function buildProductChart(Collection $products): array
    {
        $plotLeft = 74.0;
        $plotTop = 24.0;
        $plotBottom = 250.0;
        $plotHeight = $plotBottom - $plotTop;
        $count = $products->count();
        $chartWidth = max(960, ($count * 58) + 110);
        $plotRight = $chartWidth - 28.0;
        $slotWidth = ($plotRight - $plotLeft) / max(1, $count);
        $barWidth = min(34.0, max(10.0, $slotWidth * 0.58));
        $maximumQuantity = (int) max($products->pluck('quantity_sold')->all() ?: [0]);
        $step = max(1, (int) ceil($maximumQuantity / 4));
        $axisMaximum = max($step * 4, (int) (ceil($maximumQuantity / $step) * $step));
        $bars = [];

        foreach ($products->values() as $index => $product) {
            $x = $plotLeft + ($slotWidth * $index) + (($slotWidth - $barWidth) / 2);
            $barHeight = ($product['quantity_sold'] / $axisMaximum) * $plotHeight;
            $label = mb_strimwidth($product['name'], 0, 22, '…');
            $bars[] = $product + [
                'x' => $x,
                'y' => $plotBottom - $barHeight,
                'bar_width' => $barWidth,
                'bar_height' => $barHeight,
                'label' => $label,
            ];
        }

        $yTicks = [];
        foreach (range(0, 4) as $index) {
            $value = $step * $index;
            $yTicks[] = [
                'y' => $plotBottom - ($value / $axisMaximum * $plotHeight),
                'label' => number_format($value),
                'value' => $value,
            ];
        }

        return [
            'width' => $chartWidth,
            'height' => 420,
            'products' => $bars,
            'y_ticks' => $yTicks,
            'has_products' => $count > 0,
        ];
    }

    /** @param Collection<int, array<string, mixed>> $agedProducts
     * @return array<string, mixed>
     */
    private function inventoryReport(Carbon $fromMonth, Carbon $toMonth, int $agingDays, Collection $agedProducts): array
    {
        $rangeStart = $fromMonth->copy()->startOfMonth();
        $rangeEnd = $toMonth->copy()->endOfMonth();
        $totals = Product::query()
            ->toBase()
            ->selectRaw('COUNT(*) as product_count, COALESCE(SUM(stock), 0) as stock_units')
            ->selectRaw('COALESCE(SUM(CASE WHEN cost_price IS NOT NULL THEN stock * cost_price ELSE 0 END), 0) as inventory_value')
            ->selectRaw('SUM(CASE WHEN stock <= reserved_stock THEN 1 ELSE 0 END) as out_of_stock')
            ->selectRaw('SUM(CASE WHEN stock > reserved_stock AND stock <= reserved_stock + minimum_stock THEN 1 ELSE 0 END) as low_stock')
            ->selectRaw('SUM(CASE WHEN stock > 0 AND cost_price IS NULL THEN 1 ELSE 0 END) as unvalued_products')
            ->first();
        $movementTotals = InventoryMovement::query()
            ->whereBetween('created_at', [$rangeStart, $rangeEnd])
            ->selectRaw("COALESCE(SUM(CASE WHEN type IN ('opening', 'in') AND quantity > 0 THEN quantity ELSE 0 END), 0) as incoming_quantity")
            ->selectRaw("COALESCE(SUM(CASE WHEN type = 'out' AND quantity < 0 THEN ABS(quantity) ELSE 0 END), 0) as outgoing_quantity")
            ->first();

        return [
            'product_count' => (int) $totals->product_count,
            'stock_units' => (int) $totals->stock_units,
            'inventory_value' => (float) $totals->inventory_value,
            'out_of_stock' => (int) $totals->out_of_stock,
            'low_stock' => (int) $totals->low_stock,
            'unvalued_products' => (int) $totals->unvalued_products,
            'incoming_quantity' => (int) $movementTotals->incoming_quantity,
            'outgoing_quantity' => (int) $movementTotals->outgoing_quantity,
            'aging_days' => $agingDays,
            'aged_product_count' => $agedProducts->count(),
            'aged_products' => $agedProducts,
        ];
    }

    private function percentage(int $part, int $total): float
    {
        return $total > 0 ? round(($part / $total) * 100, 1) : 0.0;
    }

    private function currencyAxisStep(float $maximumValue): float
    {
        $roughStep = $maximumValue > 0 ? $maximumValue / 4 : 25000;
        $powerOfTen = 10 ** floor(log10($roughStep));
        $normalizedStep = $roughStep / $powerOfTen;
        $factor = match (true) {
            $normalizedStep <= 1 => 1,
            $normalizedStep <= 2 => 2,
            $normalizedStep <= 2.5 => 2.5,
            $normalizedStep <= 5 => 5,
            default => 10,
        };

        return $factor * $powerOfTen;
    }

    private function formatCompactCurrency(float $amount): string
    {
        if ($amount >= 1000000) {
            return rtrim(rtrim(number_format($amount / 1000000, 1, ',', '.'), '0'), ',').' tr₫';
        }

        if ($amount >= 1000) {
            return rtrim(rtrim(number_format($amount / 1000, 1, ',', '.'), '0'), ',').'k ₫';
        }

        return number_format($amount, 0, ',', '.').' ₫';
    }
}
