<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Admin') }} - {{ $branchName }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Welcome Banner -->
            <div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-2xl shadow-xl overflow-hidden mb-8 text-white">
                <div class="p-8 sm:p-10 flex flex-col md:flex-row justify-between items-center">
                    <div>
                        <h1 class="text-3xl font-bold mb-2">Halo, {{ Auth::user()->name }}!</h1>
                        <p class="text-blue-100 text-lg">Kelola pencatatan keuangan harian untuk **{{ $branchName }}** dengan akurat.</p>
                    </div>
                    <div class="mt-6 md:mt-0 bg-white/10 backdrop-blur-md px-6 py-4 rounded-2xl border border-white/20">
                        <span class="text-xs text-blue-200 block uppercase tracking-wider font-semibold">Cabang Ditugaskan</span>
                        <span class="text-xl font-extrabold text-white block">{{ $branchName }}</span>
                    </div>
                </div>
            </div>

            <!-- KPI Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <!-- Pendapatan Card -->
                <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="p-4 bg-emerald-50 text-emerald-600 rounded-xl mr-5">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Pendapatan Bulan Ini</p>
                            <h3 class="text-2xl font-bold text-gray-900 mt-1">
                                Rp {{ number_format($totalRevenue, 2, ',', '.') }}
                            </h3>
                        </div>
                    </div>
                </div>

                <!-- Pengeluaran Card -->
                <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="p-4 bg-rose-50 text-rose-600 rounded-xl mr-5">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 11l3-3m0 0l3 3m-3-3v8m0-13a9 9 0 110 18 9 9 0 010-18z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Pengeluaran Bulan Ini</p>
                            <h3 class="text-2xl font-bold text-gray-900 mt-1">
                                Rp {{ number_format($totalExpense, 2, ',', '.') }}
                            </h3>
                        </div>
                    </div>
                </div>

                <!-- Profit Card -->
                <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm flex items-center justify-between">
                    <div class="flex items-center">
                        @if ($profit >= 0)
                            <div class="p-4 bg-teal-50 text-teal-600 rounded-xl mr-5">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                                </svg>
                            </div>
                        @else
                            <div class="p-4 bg-red-50 text-red-600 rounded-xl mr-5">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path>
                                </svg>
                            </div>
                        @endif
                        <div>
                            <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Profit Bulan Ini</p>
                            <h3 class="text-2xl font-bold mt-1 {{ $profit >= 0 ? 'text-teal-600' : 'text-red-600' }}">
                                Rp {{ number_format($profit, 2, ',', '.') }}
                            </h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Action & Actions Row -->
            <div class="bg-white border border-gray-100 rounded-2xl p-6 shadow-sm mb-8">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Aksi Cepat Operasional</h3>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('admin.revenues.create') }}" class="flex-1 min-w-[200px] bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-6 py-4 rounded-xl shadow transition duration-150 flex items-center justify-center gap-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Tambah Pendapatan
                    </a>
                    <a href="{{ route('admin.expenses.create') }}" class="flex-1 min-w-[200px] bg-rose-600 hover:bg-rose-700 text-white font-semibold px-6 py-4 rounded-xl shadow transition duration-150 flex items-center justify-center gap-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Tambah Pengeluaran
                    </a>
                </div>
            </div>

            <!-- Recent Activity Split Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Recent Revenues -->
                <div class="bg-white border border-gray-100 rounded-2xl p-6 shadow-sm">
                    <div class="flex justify-between items-center mb-4 border-b border-gray-50 pb-3">
                        <h3 class="text-lg font-bold text-gray-900">Pendapatan Terbaru</h3>
                        <a href="{{ route('admin.revenues.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-800 transition">Lihat Semua</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr class="text-gray-400 font-semibold uppercase tracking-wider text-xs border-b border-gray-50">
                                    <th class="py-2">Tanggal</th>
                                    <th class="py-2">Nominal</th>
                                    <th class="py-2">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50 text-gray-600">
                                @forelse ($recentRevenues as $revenue)
                                    <tr>
                                        <td class="py-3 font-medium">{{ $revenue->revenue_date->translatedFormat('d M Y') }}</td>
                                        <td class="py-3 font-bold text-emerald-600">Rp {{ number_format($revenue->amount, 2, ',', '.') }}</td>
                                        <td class="py-3 text-xs max-w-[150px] truncate" title="{{ $revenue->notes }}">{{ $revenue->notes ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-6 text-gray-400">Belum ada catatan pendapatan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Recent Expenses -->
                <div class="bg-white border border-gray-100 rounded-2xl p-6 shadow-sm">
                    <div class="flex justify-between items-center mb-4 border-b border-gray-50 pb-3">
                        <h3 class="text-lg font-bold text-gray-900">Pengeluaran Terbaru</h3>
                        <a href="{{ route('admin.expenses.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-800 transition">Lihat Semua</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr class="text-gray-400 font-semibold uppercase tracking-wider text-xs border-b border-gray-50">
                                    <th class="py-2">Tanggal</th>
                                    <th class="py-2">Nominal</th>
                                    <th class="py-2">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50 text-gray-600">
                                @forelse ($recentExpenses as $expense)
                                    <tr>
                                        <td class="py-3 font-medium">{{ $expense->expense_date->translatedFormat('d M Y') }}</td>
                                        <td class="py-3 font-bold text-rose-600">Rp {{ number_format($expense->amount, 2, ',', '.') }}</td>
                                        <td class="py-3 text-xs max-w-[150px] truncate" title="{{ $expense->notes }}">{{ $expense->notes ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-6 text-gray-400">Belum ada catatan pengeluaran.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
