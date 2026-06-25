<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Revenue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class RevenueController extends Controller
{
    /**
     * Display a listing of the resource for the admin's branch.
     */
    public function index()
    {
        Gate::authorize('viewAny', Revenue::class);

        $branchId = auth()->user()->branch_id;
        
        $revenues = Revenue::where('branch_id', $branchId)
            ->orderBy('revenue_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.revenues.index', compact('revenues'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Gate::authorize('create', Revenue::class);

        return view('admin.revenues.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Gate::authorize('create', Revenue::class);

        $validated = $request->validate([
            'revenue_date' => 'required|date',
            'amount' => 'required|numeric|gt:0',
            'notes' => 'nullable|string',
        ], [
            'revenue_date.required' => 'Tanggal pendapatan wajib diisi.',
            'revenue_date.date' => 'Tanggal pendapatan tidak valid.',
            'amount.required' => 'Nominal pendapatan wajib diisi.',
            'amount.numeric' => 'Nominal pendapatan harus berupa angka.',
            'amount.gt' => 'Nominal pendapatan wajib angka positif.',
        ]);

        $validated['branch_id'] = auth()->user()->branch_id;

        Revenue::create($validated);

        return redirect()
            ->route('admin.revenues.index')
            ->with('success', 'Pendapatan berhasil dicatat!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Revenue $revenue)
    {
        Gate::authorize('view', $revenue);

        return view('admin.revenues.show', compact('revenue'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Revenue $revenue)
    {
        Gate::authorize('update', $revenue);

        return view('admin.revenues.edit', compact('revenue'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Revenue $revenue)
    {
        Gate::authorize('update', $revenue);

        $validated = $request->validate([
            'revenue_date' => 'required|date',
            'amount' => 'required|numeric|gt:0',
            'notes' => 'nullable|string',
        ], [
            'revenue_date.required' => 'Tanggal pendapatan wajib diisi.',
            'revenue_date.date' => 'Tanggal pendapatan tidak valid.',
            'amount.required' => 'Nominal pendapatan wajib diisi.',
            'amount.numeric' => 'Nominal pendapatan harus berupa angka.',
            'amount.gt' => 'Nominal pendapatan wajib angka positif.',
        ]);

        $revenue->update($validated);

        return redirect()
            ->route('admin.revenues.index')
            ->with('success', 'Pendapatan berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Revenue $revenue)
    {
        Gate::authorize('delete', $revenue);

        $revenue->delete();

        return redirect()
            ->route('admin.revenues.index')
            ->with('success', 'Pendapatan berhasil dihapus!');
    }
}
