<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Laporan Analisis Keuangan Multi Cabang') }}
        </h2>
    </x-slot>

    <!-- Custom CSS for print layouts -->
    <style>
        @media print {
            body {
                background-color: #ffffff !important;
                color: #000000 !important;
            }
            /* Hide sidebar, navigation header, filters, export buttons, etc */
            aside, nav, header, .no-print, form, button, .action-buttons, a {
                display: none !important;
            }
            .print-container {
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
            }
            .print-table {
                border-collapse: collapse !important;
                width: 100% !important;
            }
            .print-table th, .print-table td {
                border: 1px solid #e2e8f0 !important;
                padding: 8px !important;
            }
        }
    </style>

    <div class="py-6 print-container">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Header Section -->
            <div class="flex flex-col md:flex-row justify-between md:items-center gap-4 mb-6">
                <div>
                    <h3 class="text-2xl font-bold text-gray-900">Analisis Profitabilitas Cabang</h3>
                    <p class="text-gray-500 text-sm">Analisis pendapatan, belanja stok, gross profit, margin, dan status kesehatan keuangan per cabang.</p>
                </div>
                <!-- Export & Print Actions (Hidden in Print) -->
                <div class="flex items-center gap-3 no-print">
                    <button onclick="window.print()" class="bg-gray-800 hover:bg-gray-900 text-white px-4 py-2.5 rounded-xl font-semibold text-sm shadow transition duration-150 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                        </svg>
                        Cetak Laporan / PDF
                    </button>
                    <a href="{{ route('owner.reports.export', request()->query()) }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2.5 rounded-xl font-semibold text-sm shadow transition duration-150 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Ekspor CSV
                    </a>
                </div>
            </div>

            <!-- Filter Panel (Hidden in Print) -->
            <div class="bg-white border border-gray-100 shadow-sm rounded-2xl p-6 mb-8 no-print">
                <form method="GET" action="{{ route('owner.reports.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-6 items-end">
                    <!-- Branch Dropdown -->
                    <div>
                        <label for="branch_id" class="block text-sm font-semibold text-gray-700 mb-2">Cabang</label>
                        <select name="branch_id" id="branch_id" class="w-full border-gray-200 focus:border-blue-500 focus:ring-blue-500 rounded-xl shadow-sm transition p-3 text-sm">
                            <option value="">Semua Cabang</option>
                            @foreach ($filterBranches as $branch)
                                <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>
                                    {{ $branch->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Start Date -->
                    <div>
                        <label for="start_date" class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Mulai</label>
                        <input type="date" name="start_date" id="start_date" value="{{ request('start_date') }}" class="w-full border-gray-200 focus:border-blue-500 focus:ring-blue-500 rounded-xl shadow-sm transition p-3 text-sm">
                    </div>

                    <!-- End Date -->
                    <div>
                        <label for="end_date" class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Selesai</label>
                        <input type="date" name="end_date" id="end_date" value="{{ request('end_date') }}" class="w-full border-gray-200 focus:border-blue-500 focus:ring-blue-500 rounded-xl shadow-sm transition p-3 text-sm">
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex gap-3">
                        <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm px-4 py-3.5 rounded-xl shadow transition duration-150 text-center">
                            Filter
                        </button>
                        <a href="{{ route('owner.reports.index') }}" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold text-sm px-4 py-3.5 rounded-xl transition duration-150 text-center">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            <!-- Stats Overview Cards (Consolidated filtered values) -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <!-- Filtered Revenue Card -->
                <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm flex items-center">
                    <div class="p-4 bg-emerald-50 text-emerald-600 rounded-xl mr-5">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Pendapatan Terfilter</p>
                        <h4 class="text-xl font-bold text-gray-900 mt-1">
                            Rp {{ number_format($totalRevenue, 2, ',', '.') }}
                        </h4>
                    </div>
                </div>

                <!-- Filtered Expense Card -->
                <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm flex items-center">
                    <div class="p-4 bg-rose-50 text-rose-600 rounded-xl mr-5">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 11l3-3m0 0l3 3m-3-3v8m0-13a9 9 0 110 18 9 9 0 010-18z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Belanja Stok Terfilter</p>
                        <h4 class="text-xl font-bold text-gray-900 mt-1">
                            Rp {{ number_format($totalExpense, 2, ',', '.') }}
                        </h4>
                    </div>
                </div>

                <!-- Filtered Gross Profit Card -->
                <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm flex items-center">
                    <div class="p-4 rounded-xl mr-5 {{ $totalGrossProfit >= 0 ? 'bg-teal-50 text-teal-600' : 'bg-red-50 text-red-600' }}">
                        @if ($totalGrossProfit >= 0)
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                            </svg>
                        @else
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path>
                            </svg>
                        @endif
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Gross Profit Terfilter</p>
                        <h4 class="text-xl font-bold mt-1 {{ $totalGrossProfit >= 0 ? 'text-teal-600' : 'text-red-600' }}">
                            Rp {{ number_format($totalGrossProfit, 2, ',', '.') }}
                        </h4>
                    </div>
                </div>

                <!-- Filtered Profit Margin Card -->
                <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm flex items-center">
                    <div class="p-4 bg-indigo-50 text-indigo-600 rounded-xl mr-5">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Margin Terfilter</p>
                        <h4 class="text-xl font-bold text-gray-900 mt-1">
                            {{ number_format($consolidatedMargin, 2, ',', '.') }}%
                        </h4>
                    </div>
                </div>
            </div>

            <!-- Financial Table Detail Report -->
            <div class="bg-white overflow-hidden shadow-sm border border-gray-100 rounded-2xl">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse print-table">
                        <thead>
                            <tr class="bg-gray-50 text-gray-500 text-xs font-semibold uppercase tracking-wider border-b border-gray-100">
                                <th class="p-4 pl-6">Cabang</th>
                                <th class="p-4">Kota</th>
                                <th class="p-4">Total Pendapatan</th>
                                <th class="p-4">Belanja Stok</th>
                                <th class="p-4">Gross Profit</th>
                                <th class="p-4">Profit Margin</th>
                                <th class="p-4 pr-6">Status Kesehatan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50 text-sm text-gray-700">
                            @forelse ($reportData as $row)
                                <tr class="hover:bg-gray-50/50 transition">
                                    <!-- Cabang -->
                                    <td class="p-4 pl-6 font-semibold text-gray-900">
                                        {{ $row['branch_name'] }}
                                        <div class="text-xs font-normal text-gray-400 mt-0.5">{{ $row['address'] }}</div>
                                    </td>
                                    <!-- Kota -->
                                    <td class="p-4 text-gray-500">
                                        {{ $row['city'] }}
                                    </td>
                                    <!-- Pendapatan -->
                                    <td class="p-4 font-medium text-gray-900">
                                        Rp {{ number_format($row['revenue'], 2, ',', '.') }}
                                    </td>
                                    <!-- Belanja Stok -->
                                    <td class="p-4 font-medium text-gray-900">
                                        Rp {{ number_format($row['expense'], 2, ',', '.') }}
                                    </td>
                                    <!-- Gross Profit -->
                                    <td class="p-4">
                                        <span class="font-bold {{ $row['gross_profit'] >= 0 ? 'text-teal-600' : 'text-red-600' }}">
                                            Rp {{ number_format($row['gross_profit'], 2, ',', '.') }}
                                        </span>
                                    </td>
                                    <!-- Profit Margin -->
                                    <td class="p-4 font-bold text-gray-900">
                                        {{ number_format($row['margin'], 2, ',', '.') }}%
                                    </td>
                                    <!-- Status Kesehatan Badge -->
                                    <td class="p-4 pr-6">
                                        @if ($row['status'] === 'Sangat Sehat')
                                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                {{ $row['status'] }}
                                            </span>
                                        @elseif ($row['status'] === 'Stabil')
                                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-blue-50 text-blue-700 border border-blue-200">
                                                {{ $row['status'] }}
                                            </span>
                                        @elseif ($row['status'] === 'Waspada')
                                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-amber-50 text-amber-700 border border-amber-200">
                                                {{ $row['status'] }}
                                            </span>
                                        @else
                                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-red-50 text-red-700 border border-red-200">
                                                {{ $row['status'] }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center p-12 text-gray-400">
                                        <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                        Tidak ditemukan data performa finansial cabang yang cocok dengan filter.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        <!-- Total Row -->
                        @if ($reportData->isNotEmpty())
                            <tfoot>
                                <tr class="bg-gray-100 font-bold text-gray-900 border-t-2 border-gray-200">
                                    <td class="p-4 pl-6" colspan="2">TOTAL KONSOLIDASI</td>
                                    <td class="p-4">Rp {{ number_format($totalRevenue, 2, ',', '.') }}</td>
                                    <td class="p-4">Rp {{ number_format($totalExpense, 2, ',', '.') }}</td>
                                    <td class="p-4">
                                        <span class="{{ $totalGrossProfit >= 0 ? 'text-teal-600' : 'text-red-600' }}">
                                            Rp {{ number_format($totalGrossProfit, 2, ',', '.') }}
                                        </span>
                                    </td>
                                    <td class="p-4">{{ number_format($consolidatedMargin, 2, ',', '.') }}%</td>
                                    <td class="p-4 pr-6">
                                        @php
                                            $consolidatedStatus = 'Rugi';
                                            if ($consolidatedMargin > 20) {
                                                $consolidatedStatus = 'Sangat Sehat';
                                            } elseif ($consolidatedMargin >= 10) {
                                                $consolidatedStatus = 'Stabil';
                                            } elseif ($consolidatedMargin >= 0) {
                                                $consolidatedStatus = 'Waspada';
                                            }
                                        @endphp
                                        <span class="text-xs uppercase font-extrabold tracking-wider">
                                            {{ $consolidatedStatus }}
                                        </span>
                                    </td>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>
            </div>

            <!-- Business Rule Reference Card (Hidden in Print) -->
            <div class="mt-8 bg-gray-50 border border-gray-100 rounded-2xl p-6 no-print">
                <h4 class="font-bold text-gray-900 mb-3 text-sm">Panduan Metrik Kesehatan Finansial (Profit Margin):</h4>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <div class="bg-white p-3 rounded-xl border border-gray-100 flex flex-col">
                        <span class="text-xs font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded-full w-max mb-1">Sangat Sehat</span>
                        <span class="text-xs font-bold text-gray-800">> 20%</span>
                        <span class="text-[10px] text-gray-400 mt-1">Profit tinggi, efisiensi belanja stok sangat optimal.</span>
                    </div>
                    <div class="bg-white p-3 rounded-xl border border-gray-100 flex flex-col">
                        <span class="text-xs font-semibold text-blue-700 bg-blue-50 border border-blue-200 px-2 py-0.5 rounded-full w-max mb-1">Stabil</span>
                        <span class="text-xs font-bold text-gray-800">10% - 20%</span>
                        <span class="text-[10px] text-gray-400 mt-1">Performa seimbang dan arus kas berjalan sehat.</span>
                    </div>
                    <div class="bg-white p-3 rounded-xl border border-gray-100 flex flex-col">
                        <span class="text-xs font-semibold text-amber-700 bg-amber-50 border border-amber-200 px-2 py-0.5 rounded-full w-max mb-1">Waspada</span>
                        <span class="text-xs font-bold text-gray-800">0% - 10%</span>
                        <span class="text-[10px] text-gray-400 mt-1">Margin tipis, disarankan meninjau ulang belanja stok.</span>
                    </div>
                    <div class="bg-white p-3 rounded-xl border border-gray-100 flex flex-col">
                        <span class="text-xs font-semibold text-red-700 bg-red-50 border border-red-200 px-2 py-0.5 rounded-full w-max mb-1">Rugi</span>
                        <span class="text-xs font-bold text-gray-800">< 0%</span>
                        <span class="text-[10px] text-gray-400 mt-1">Beban belanja stok melebihi pendapatan penjualan.</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
