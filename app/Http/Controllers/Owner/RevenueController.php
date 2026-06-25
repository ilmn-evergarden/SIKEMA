<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Revenue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class RevenueController extends Controller
{
    /**
     * Display a listing of all branch revenues with filtering options for owner.
     */
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Revenue::class);

        if (auth()->user()->role !== 'owner') {
            abort(403, 'Hanya Owner yang dapat mengakses halaman ini.');
        }

        // Get branches list for filtering options
        $branches = Branch::orderBy('name')->get();

        // Build filtering query
        $query = Revenue::with('branch');

        if ($request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('revenue_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('revenue_date', '<=', $request->end_date);
        }

        // Calculate total filtered amount
        $totalAmount = (float) $query->sum('amount');

        // Paginate results
        $revenues = $query->orderBy('revenue_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(20)
            ->withQueryString();

        return view('owner.revenues.index', compact('revenues', 'branches', 'totalAmount'));
    }
}
