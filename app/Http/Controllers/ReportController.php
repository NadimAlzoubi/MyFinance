<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $year = $request->input('year', now()->year);
        $month = $request->input('month', now()->month);

        $data = $this->getReportData($request, $year, $month);

        return Inertia::render('Reports/Monthly', [
            'reportData' => $data,
            'filters' => ['year' => (int)$year, 'month' => (int)$month],
        ]);
    }
    public function export(Request $request)
    {
        $year = $request->input('year', now()->year);
        $month = $request->input('month', now()->month);

        $filters = [
            'year' => $year,
            'month' => $month,
        ];

        $data = $this->getReportData($request, $year, $month);
        $data['monthName'] = Carbon::createFromDate($year, $month)->format('F');

        return Pdf::loadView('reports.monthly_pdf', [
            'data' => $data,
            'filters' => $filters,
        ])->download("expenses-report-{$year}-{$month}.pdf");
    }


    private function getReportData(Request $request, $year, $month)
    {
        $expensesQuery = $request->user()->expenses()
            ->whereYear('spent_at', $year)
            ->whereMonth('spent_at', $month);

        $total = $expensesQuery->sum('amount');
        $count = $expensesQuery->count();

        $summary = $expensesQuery
            ->with('category:id,name')
            ->select('category_id', DB::raw('COUNT(*) as count'), DB::raw('SUM(amount) as total'))
            ->groupBy('category_id')
            ->orderBy('total', 'desc')
            ->get()
            ->map(fn($item) => [
                'category_name' => $item->category->name,
                'count' => $item->count,
                'total' => (float) $item->total,
                'percentage' => $total > 0 ? round(((float)$item->total / $total) * 100, 2) : 0,
            ]);

        return [
            'total' => (float) $total,
            'average' => $count > 0 ? (float)($total / $count) : 0,
            'transactions_count' => $count,
            'summary' => $summary,
        ];
    }
}
