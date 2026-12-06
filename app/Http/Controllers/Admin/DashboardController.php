<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'week' => ['nullable', 'date_format:Y-m-d'],
        ]);
        $todayStart = today()->startOfDay();
        $todayEnd = today()->endOfDay();
        $weekStart = Carbon::parse($validated['week'] ?? today()->toDateString())->startOfWeek(Carbon::MONDAY);
        $weekEnd = $weekStart->copy()->addDays(6)->endOfDay();
        $isAdministrator = $request->user()->role === 'admin';

        $weeklyRevenueByDate = Order::query()
            ->where('status', 'completed')
            ->whereBetween('created_at', [$weekStart->copy()->startOfDay(), $weekEnd])
            ->selectRaw('DATE(created_at) as revenue_date, SUM(total) as daily_revenue')
            ->groupByRaw('DATE(created_at)')
            ->pluck('daily_revenue', 'revenue_date');

        return view('admin.dashboard', [
            'ordersToday' => Order::query()->whereBetween('created_at', [$todayStart, $todayEnd])->count(),
            'revenueToday' => Order::query()
                ->where('status', 'completed')
                ->whereBetween('created_at', [$todayStart, $todayEnd])
                ->sum('total'),
            'pendingConfirmationOrders' => Order::query()->where('status', 'pending_confirmation')->count(),
            'newCustomers' => User::query()
                ->where('role', 'customer')
                ->whereBetween('created_at', [$todayStart, $todayEnd])
                ->count(),
            'unresolvedContactCount' => $isAdministrator
                ? ContactMessage::query()->whereIn('status', ['new', 'in_progress'])->count()
                : 0,
            'unresolvedContactMessages' => $isAdministrator
                ? ContactMessage::query()->whereIn('status', ['new', 'in_progress'])->latest()->take(5)->get()
                : collect(),
            'lowStock' => Product::query()
                ->where('is_active', true)
                ->whereRaw('stock <= reserved_stock + minimum_stock')
                ->count(),
            'ordersToProcess' => Order::query()
                ->whereNotIn('status', ['completed', 'cancelled', 'returned'])
                ->latest()
                ->take(8)
                ->get(),
            'lowStockProducts' => Product::query()
                ->where('is_active', true)
                ->whereRaw('stock <= reserved_stock + minimum_stock')
                ->orderBy('stock')
                ->take(6)
                ->get(),
            'isAdministrator' => $isAdministrator,
            'selectedDate' => Carbon::parse($validated['week'] ?? today()->toDateString()),
            'revenueChart' => $this->buildRevenueChart($weeklyRevenueByDate, $weekStart),
        ]);
    }

    /**
     * @return array{
     *     points: list<array{x: float, y: float, revenue: float, date: string, weekday: string, dateLabel: string}>,
     *     yTicks: list<array{y: float, label: string, value: float}>,
     *     linePath: string,
     *     areaPath: string,
     *     weekStart: string,
     *     weekEnd: string
     * }
     */
    private function buildRevenueChart(Collection $dailyRevenueByDate, Carbon $weekStart): array
    {
        $weekdayLabels = ['Thứ 2', 'Thứ 3', 'Thứ 4', 'Thứ 5', 'Thứ 6', 'Thứ 7', 'Chủ nhật'];
        $chartLeft = 98.0;
        $chartRight = 900.0;
        $chartTop = 24.0;
        $chartBottom = 222.0;
        $chartHeight = $chartBottom - $chartTop;
        $chartWidth = $chartRight - $chartLeft;
        $points = [];

        foreach (range(0, 6) as $dayOffset) {
            $day = $weekStart->copy()->addDays($dayOffset);
            $revenue = (float) $dailyRevenueByDate->get($day->toDateString(), 0);

            $points[] = [
                'x' => $chartLeft + ($chartWidth * $dayOffset / 6),
                'y' => $chartBottom,
                'revenue' => $revenue,
                'date' => $day->toDateString(),
                'weekday' => $weekdayLabels[$dayOffset],
                'dateLabel' => $day->format('d/m'),
            ];
        }

        $maximumRevenue = max(array_column($points, 'revenue'));
        $step = $this->revenueAxisStep($maximumRevenue);
        $axisMaximum = max($step * 4, ceil($maximumRevenue / $step) * $step);

        foreach ($points as &$point) {
            $point['y'] = $chartBottom - ($point['revenue'] / $axisMaximum * $chartHeight);
        }
        unset($point);

        $lineSegments = [];
        foreach ($points as $index => $point) {
            $command = $index === 0 ? 'M' : 'L';
            $lineSegments[] = sprintf('%s %.2f %.2f', $command, $point['x'], $point['y']);
        }

        $areaPath = sprintf(
            'M %.2f %.2f %s L %.2f %.2f Z',
            $points[0]['x'],
            $chartBottom,
            implode(' ', array_map(fn (array $point): string => sprintf('L %.2f %.2f', $point['x'], $point['y']), $points)),
            $points[6]['x'],
            $chartBottom,
        );

        $yTicks = [];
        foreach (range(0, 4) as $tickIndex) {
            $value = $step * $tickIndex;
            $yTicks[] = [
                'y' => $chartBottom - ($value / $axisMaximum * $chartHeight),
                'label' => $this->formatCompactCurrency($value),
                'value' => $value,
            ];
        }

        return [
            'points' => $points,
            'yTicks' => $yTicks,
            'linePath' => implode(' ', $lineSegments),
            'areaPath' => $areaPath,
            'weekStart' => $weekStart->format('d/m/Y'),
            'weekEnd' => $weekStart->copy()->addDays(6)->format('d/m/Y'),
        ];
    }

    private function revenueAxisStep(float $maximumRevenue): float
    {
        $roughStep = $maximumRevenue > 0 ? $maximumRevenue / 4 : 25000;
        $powerOfTen = 10 ** floor(log10($roughStep));
        $normalizedStep = $roughStep / $powerOfTen;
        $stepFactor = match (true) {
            $normalizedStep <= 1 => 1,
            $normalizedStep <= 2 => 2,
            $normalizedStep <= 2.5 => 2.5,
            $normalizedStep <= 5 => 5,
            default => 10,
        };

        return $stepFactor * $powerOfTen;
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
