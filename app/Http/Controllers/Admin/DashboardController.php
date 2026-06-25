<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Revenue;
use App\Models\Expense;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the Admin Dashboard.
     */
    public function index()
    {
        $user = auth()->user();
        $branch = $user->branch;
        
        // Handle case where admin is not assigned to a branch yet
        if (!$branch) {
            return view('admin.dashboard', [
                'branchName' => 'Belum Ditugaskan',
                'totalRevenue' => 0,
                'totalExpense' => 0,
                'profit' => 0,
                'recentRevenues' => collect(),
                'recentExpenses' => collect(),
            ]);
        }

        $branchId = $branch->id;
        $branchName = $branch->name;

        // Current month query range
        $startOfMonth = now()->startOfMonth()->toDateString();
        $endOfMonth = now()->endOfMonth()->toDateString();

        // Calculate total revenues this month
        $totalRevenue = (float) Revenue::where('branch_id', $branchId)
            ->whereBetween('revenue_date', [$startOfMonth, $endOfMonth])
            ->sum('amount');

        // Calculate total expenses this month
        $totalExpense = (float) Expense::where('branch_id', $branchId)
            ->whereBetween('expense_date', [$startOfMonth, $endOfMonth])
            ->sum('amount');

        // Calculate profit
        $profit = $totalRevenue - $totalExpense;

        // Fetch 5 recent revenues
        $recentRevenues = Revenue::where('branch_id', $branchId)
            ->orderBy('revenue_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Fetch 5 recent expenses
        $recentExpenses = Expense::where('branch_id', $branchId)
            ->orderBy('expense_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'branchName',
            'totalRevenue',
            'totalExpense',
            'profit',
            'recentRevenues',
            'recentExpenses'
        ));
    }
}
