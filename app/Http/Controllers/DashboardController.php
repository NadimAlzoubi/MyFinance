<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $now = Carbon::now();

        // 1) Total expenses this month
        $totalThisMonth = $user->expenses()
            ->whereYear('spent_at', $now->year)
            ->whereMonth('spent_at', $now->month)
            ->sum('amount');

        // 2) Total expenses last month
        $lastMonth = $now->copy()->subMonth();
        $totalLastMonth = $user->expenses()
            ->whereYear('spent_at', $lastMonth->year)
            ->whereMonth('spent_at', $lastMonth->month)
            ->sum('amount');

        // 3) Number of expenses this month
        $countThisMonth = $user->expenses()
            ->whereYear('spent_at', $now->year)
            ->whereMonth('spent_at', $now->month)
            ->count();

        // 4) Average spending per day (this month)
        $dayOfMonth = $now->day; // اليوم الحالي من الشهر
        $avgPerDay = $dayOfMonth > 0 ? round($totalThisMonth / $dayOfMonth, 2) : 0;

        // 5) Category distribution for this month
        $categoryDistribution = $user->expenses()
            ->with('category')
            ->whereYear('spent_at', $now->year)
            ->whereMonth('spent_at', $now->month)
            ->select('category_id', DB::raw('SUM(amount) as total'))
            ->groupBy('category_id')
            ->get()
            ->map(fn($item) => [
                'name' => $item->category->name,
                'total' => (float) $item->total,
            ]);

        // 6) Last 6 months totals
        $last6Months = collect(range(5, 0))->map(function ($i) use ($user) {
            $date = Carbon::now()->subMonths($i);
            return [
                'label' => $date->format('M Y'),
                'total' => (float) $user->expenses()
                    ->whereYear('spent_at', $date->year)
                    ->whereMonth('spent_at', $date->month)
                    ->sum('amount'),
            ];
        });

        return Inertia::render('Dashboard', [
            'stats' => [
                'totalThisMonth' => number_format($totalThisMonth, 2),
                'totalLastMonth' => number_format($totalLastMonth, 2),
                'avgPerDay' => number_format($avgPerDay, 2),
                'countThisMonth' => $countThisMonth,
                'categoryDistribution' => $categoryDistribution,
                'last6Months' => $last6Months,
            ]
        ]);
    }
}
