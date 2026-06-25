<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Laporan Pendapatan Multi Cabang') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Description -->
            <div class="mb-8">
                <h3 class="text-2xl font-bold text-gray-900">Analisis Pendapatan Konsolidasi</h3>
                <p class="text-gray-500 text-sm">Pantau performa keuangan seluruh cabang SIKEMA melalui filter terpadu di bawah ini.</p>
            </div>

            <!-- Stats Overview Card -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <!-- Total Revenue Stats Card -->
                <div class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl p-6 text-white shadow-md relative overflow-hidden">
                    <div class="absolute right-0 bottom-0 opacity-15 translate-x-3 translate-y-3">
                        <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path d="M8.433 7.418c.554-.589 1.448-.589 2.002 0l.207.22 1.213-.814-.207-.22a3.46 3.46 0 00-4.99 0l-.045.049a2.919 2.919 0 000 4.113l2.238 2.378a.92.92 0 010 1.297l-.207.22-1.213-.814.207-.22a2.919 2.919 0 000-4.113l-2.238-2.378a3.46 3.46 0 000-4.99l.045-.049z"></path>
                            <path fill-rule="evenodd" d="M4 4a2 2 0 00-2 2v8a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2H4zm1.5 3a1.5 1.5 0 100 3 1.5 1.5 0 000-3zm6.75 4.5a.75.75 0 10-1.5 0 .75.75 0 001.5 0z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <p class="text-teal-100 text-xs font-semibold uppercase tracking-wider mb-1">Total Pendapatan Terfilter</p>
                    <h3 class="text-3xl font-bold tracking-tight">
                        Rp {{ number_format($totalAmount, 2, ',', '.') }}
                    </h3>
                    <p class="text-teal-100 text-xs mt-4">Kombinasi data pendapatan seluruh cabang berdasarkan filter yang aktif.</p>
                </div>

                <!-- Total Records Stats Card -->
                <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm flex items-center">
                    <div class="p-4 bg-blue-50 text-blue-600 rounded-xl mr-5">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Total Laporan Transaksi</p>
                        <h3 class="text-3xl font-bold text-gray-800">{{ $revenues->total() }}</h3>
                    </div>
                </div>

                <!-- Average Revenue Card -->
                <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm flex items-center">
                    <div class="p-4 bg-purple-50 text-purple-600 rounded-xl mr-5">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Rata-rata Pendapatan</p>
                        <h3 class="text-3xl font-bold text-gray-800">
                            Rp {{ number_format($revenues->total() > 0 ? $totalAmount / $revenues->total() : 0, 2, ',', '.') }}
                        </h3>
                    </div>
                </div>
            </div>

            <!-- Filter Panel -->
            <div class="bg-white border border-gray-100 shadow-sm rounded-2xl p-6 mb-8">
                <form method="GET" action="{{ route('owner.revenues.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-6 items-end">
                    <!-- Branch Filter -->
                    <div>
                        <label for="branch_id" class="block text-sm font-semibold text-gray-700 mb-2">Cabang</label>
                        <select name="branch_id" id="branch_id" class="w-full border-gray-200 focus:border-blue-500 focus:ring-blue-500 rounded-xl shadow-sm transition p-3 text-sm">
                            <option value="">Semua Cabang</option>
                            @foreach ($branches as $branch)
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
                        <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm px-4 py-3 rounded-xl shadow transition duration-150 text-center">
                            Filter
                        </button>
                        <a href="{{ route('owner.revenues.index') }}" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold text-sm px-4 py-3 rounded-xl transition duration-150 text-center">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            <!-- Table Card -->
            <div class="bg-white overflow-hidden shadow-sm border border-gray-100 rounded-2xl">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 text-gray-500 text-xs font-semibold uppercase tracking-wider border-b border-gray-100">
                                <th class="p-4 pl-6">Cabang</th>
                                <th class="p-4">Tanggal Pendapatan</th>
                                <th class="p-4">Nominal</th>
                                <th class="p-4 pr-6">Catatan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50 text-sm text-gray-700">
                            @forelse ($revenues as $revenue)
                                <tr class="hover:bg-gray-50/50 transition">
                                    <td class="p-4 pl-6">
                                        <span class="px-2.5 py-1 text-xs font-semibold text-indigo-800 bg-indigo-50 rounded-full">
                                            {{ $revenue->branch?->name ?? 'Cabang Tidak Diketahui' }}
                                        </span>
                                        <div class="text-xs text-gray-400 mt-1">
                                            Kota: {{ $revenue->branch?->city ?? '-' }}
                                        </div>
                                    </td>
                                    <td class="p-4 font-medium text-gray-900">
                                        {{ $revenue->revenue_date->translatedFormat('d F Y') }}
                                    </td>
                                    <td class="p-4">
                                        <span class="font-bold text-green-600">
                                            Rp {{ number_format($revenue->amount, 2, ',', '.') }}
                                        </span>
                                    </td>
                                    <td class="p-4 pr-6 text-gray-500">
                                        {{ $revenue->notes ?? '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center p-12 text-gray-400">
                                        <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                        Tidak ditemukan data pendapatan yang cocok dengan filter.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Links -->
                @if ($revenues->hasPages())
                    <div class="p-4 border-t border-gray-50 bg-gray-50">
                        {{ $revenues->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
