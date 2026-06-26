<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the Owner Dashboard with financial summary.
     */
    public function index()
    {
        if (auth()->user()->role !== 'owner') {
            abort(403, 'Hanya Owner yang dapat mengakses halaman ini.');
        }

        $data = $this->getDashboardData();

        return view('owner.dashboard', $data);
    }

    /**
     * Return JSON data for AJAX polling.
     */
    public function apiData()
    {
        if (auth()->user()->role !== 'owner') {
            abort(403, 'Hanya Owner yang dapat mengakses halaman ini.');
        }

        $data = $this->getDashboardData();

        return response()->json($data);
    }

    /**
     * Fetch and compile dynamic dashboard data.
     */
    private function getDashboardData()
    {
        // Get all branches with sum of revenues and expenses
        $branches = Branch::withSum('revenues', 'amount')
            ->withSum('expenses', 'amount')
            ->get()
            ->map(function ($branch) {
                $revenue = (float) ($branch->revenues_sum_amount ?? 0);
                $expense = (float) ($branch->expenses_sum_amount ?? 0);
                $grossProfit = $revenue - $expense;
                $margin = $revenue > 0 ? ($grossProfit / $revenue) * 100 : ($expense > 0 ? -100.00 : 0.00);

                return [
                    'branch' => $branch,
                    'revenue' => $revenue,
                    'expense' => $expense,
                    'gross_profit' => $grossProfit,
                    'margin' => $margin,
                ];
            });

        // Consolidated stats
        $totalRevenue = $branches->sum('revenue');
        $totalExpense = $branches->sum('expense');
        $grossProfit = $totalRevenue - $totalExpense;
        $profitMargin = $totalRevenue > 0 ? ($grossProfit / $totalRevenue) * 100 : 0.00;

        // Filter out branches with no activity for best/worst highlights
        $activeBranches = $branches->filter(function ($b) {
            return $b['revenue'] > 0 || $b['expense'] > 0;
        });

        $bestBranch = null;
        $worstBranch = null;

        if ($activeBranches->isNotEmpty()) {
            // Sort by gross profit descending to get the best
            $bestBranch = $activeBranches->sortByDesc('gross_profit')->first();
            // Sort by gross profit ascending to get the worst
            $worstBranch = $activeBranches->sortBy('gross_profit')->first();
        }

        return [
            'totalRevenue' => $totalRevenue,
            'totalExpense' => $totalExpense,
            'grossProfit' => $grossProfit,
            'profitMargin' => $profitMargin,
            'bestBranch' => $bestBranch,
            'worstBranch' => $worstBranch,
        ];
    }
}
