<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ExpenseController extends Controller
{
    /**
     * Display a listing of all branch expenses with filtering options for owner.
     */
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Expense::class);

        if (auth()->user()->role !== 'owner') {
            abort(403, 'Hanya Owner yang dapat mengakses halaman ini.');
        }

        // Get branches list for filtering options
        $branches = Branch::orderBy('name')->get();

        // Build filtering query
        $query = Expense::with('branch');

        if ($request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('expense_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('expense_date', '<=', $request->end_date);
        }

        // Calculate total filtered amount
        $totalAmount = (float) $query->sum('amount');

        // Paginate results
        $expenses = $query->orderBy('expense_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(20)
            ->withQueryString();

        return view('owner.expenses.index', compact('expenses', 'branches', 'totalAmount'));
    }
}
