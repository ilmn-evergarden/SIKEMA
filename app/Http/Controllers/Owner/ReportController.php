<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Display the financial report list with filtering options.
     */
    public function index(Request $request)
    {
        if (auth()->user()->role !== 'owner') {
            abort(403, 'Hanya Owner yang dapat mengakses halaman ini.');
        }

        // Get filter values
        $branchId = $request->input('branch_id');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        // Fetch list of branches for filter select
        $filterBranches = Branch::orderBy('name')->get();

        // Get report data
        $reportData = $this->getReportData($branchId, $startDate, $endDate);

        // Calculate consolidated summaries of filtered branches
        $totalRevenue = $reportData->sum('revenue');
        $totalExpense = $reportData->sum('expense');
        $totalGrossProfit = $totalRevenue - $totalExpense;
        $consolidatedMargin = $totalRevenue > 0 ? ($totalGrossProfit / $totalRevenue) * 100 : 0.00;

        return view('owner.reports.index', compact(
            'reportData',
            'filterBranches',
            'totalRevenue',
            'totalExpense',
            'totalGrossProfit',
            'consolidatedMargin'
        ));
    }

    /**
     * Export the financial report to CSV.
     */
    public function export(Request $request)
    {
        if (auth()->user()->role !== 'owner') {
            abort(403, 'Hanya Owner yang dapat mengakses halaman ini.');
        }

        $branchId = $request->input('branch_id');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $reportData = $this->getReportData($branchId, $startDate, $endDate);

        $filename = "Laporan_Keuangan_SIKEMA_" . now()->format('Ymd_His') . ".csv";

        $headers = [
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['Nama Cabang', 'Kota', 'Total Pendapatan (Rp)', 'Total Pengeluaran (Rp)', 'Gross Profit (Rp)', 'Profit Margin (%)', 'Status Kesehatan'];

        $callback = function() use($reportData, $columns) {
            $file = fopen('php://output', 'w');
            // Write UTF-8 BOM for Excel compatibility
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            fputcsv($file, $columns, ',');

            foreach ($reportData as $row) {
                fputcsv($file, [
                    $row['branch_name'],
                    $row['city'],
                    number_format($row['revenue'], 2, ',', '.'),
                    number_format($row['expense'], 2, ',', '.'),
                    number_format($row['gross_profit'], 2, ',', '.'),
                    number_format($row['margin'], 2, ',', '.') . '%',
                    $row['status'],
                ], ',');
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Query and calculate financial aggregate data.
     */
    private function getReportData($branchId = null, $startDate = null, $endDate = null)
    {
        $query = Branch::query();

        if ($branchId) {
            $query->where('id', $branchId);
        }

        $branches = $query->withSum(['revenues' => function ($q) use ($startDate, $endDate) {
            if ($startDate) {
                $q->whereDate('revenue_date', '>=', $startDate);
            }
            if ($endDate) {
                $q->whereDate('revenue_date', '<=', $endDate);
            }
        }], 'amount')
        ->withSum(['expenses' => function ($q) use ($startDate, $endDate) {
            if ($startDate) {
                $q->whereDate('expense_date', '>=', $startDate);
            }
            if ($endDate) {
                $q->whereDate('expense_date', '<=', $endDate);
            }
        }], 'amount')
        ->orderBy('name')
        ->get();

        return $branches->map(function ($branch) {
            $revenue = (float) ($branch->revenues_sum_amount ?? 0);
            $expense = (float) ($branch->expenses_sum_amount ?? 0);
            $grossProfit = $revenue - $expense;
            $margin = $revenue > 0 ? ($grossProfit / $revenue) * 100 : ($expense > 0 ? -100.00 : 0.00);

            // Status determination based on rules
            if ($margin > 20) {
                $status = 'Sangat Sehat';
            } elseif ($margin >= 10) {
                $status = 'Stabil';
            } elseif ($margin >= 0) {
                $status = 'Waspada';
            } else {
                $status = 'Rugi';
            }

            return [
                'branch_id' => $branch->id,
                'branch_name' => $branch->name,
                'city' => $branch->city,
                'address' => $branch->address,
                'revenue' => $revenue,
                'expense' => $expense,
                'gross_profit' => $grossProfit,
                'margin' => $margin,
                'status' => $status,
            ];
        });
    }
}
