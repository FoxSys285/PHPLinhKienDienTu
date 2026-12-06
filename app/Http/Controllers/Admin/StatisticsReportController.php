<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\StatisticsReportService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StatisticsReportController extends Controller
{
    public function index(Request $request, StatisticsReportService $reports): View
    {
        $validated = $request->validate([
            'from_month' => ['nullable', 'date_format:Y-m'],
            'to_month' => ['nullable', 'date_format:Y-m'],
            'order_interval' => ['nullable', Rule::in(['day', 'week', 'month'])],
            'aging_days' => ['nullable', Rule::in(['30', '60', '90', '180', '365'])],
        ]);

        $defaultToMonth = today()->startOfMonth();
        $defaultFromMonth = $defaultToMonth->copy()->subMonths(11);
        $fromMonth = Carbon::parse(($validated['from_month'] ?? $defaultFromMonth->format('Y-m')).'-01')->startOfMonth();
        $toMonth = Carbon::parse(($validated['to_month'] ?? $defaultToMonth->format('Y-m')).'-01')->startOfMonth();

        if ($toMonth->lt($fromMonth)) {
            throw ValidationException::withMessages([
                'to_month' => 'Tháng kết thúc phải bằng hoặc sau tháng bắt đầu.',
            ]);
        }

        $monthCount = (($toMonth->year - $fromMonth->year) * 12) + $toMonth->month - $fromMonth->month + 1;
        if ($monthCount > 36) {
            throw ValidationException::withMessages([
                'from_month' => 'Khoảng báo cáo tối đa là 36 tháng.',
            ]);
        }

        $orderInterval = $validated['order_interval'] ?? 'month';
        $agingDays = (int) ($validated['aging_days'] ?? 90);

        return view('admin.reports.index', [
            'report' => $reports->build($fromMonth, $toMonth, $orderInterval, $agingDays),
            'filters' => [
                'from_month' => $fromMonth->format('Y-m'),
                'to_month' => $toMonth->format('Y-m'),
                'order_interval' => $orderInterval,
                'aging_days' => $agingDays,
            ],
        ]);
    }
}
