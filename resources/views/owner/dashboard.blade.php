<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Owner') }}
        </h2>
    </x-slot>

    <!-- Custom CSS styles for AJAX update micro-animations -->
    <style>
        @keyframes pulse-highlight {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); text-shadow: 0 0 10px rgba(99, 102, 241, 0.3); }
            100% { transform: scale(1); }
        }
        .highlight-update {
            animation: pulse-highlight 0.6s ease-in-out;
        }
    </style>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Welcome Banner -->
            <div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-2xl shadow-xl overflow-hidden mb-8 text-white">
                <div class="p-8 sm:p-10 flex flex-col md:flex-row justify-between items-center">
                    <div>
                        <h1 class="text-3xl font-bold mb-2">Selamat Datang Kembali, {{ Auth::user()->name }}!</h1>
                        <p class="text-blue-100 text-lg">Pantau performa bisnis konsolidasi dan analisis kesehatan finansial seluruh cabang SIKEMA secara real-time.</p>
                    </div>
                    <div class="mt-6 md:mt-0 flex gap-3">
                        <a href="{{ route('owner.reports.index') }}" class="bg-white text-blue-700 px-6 py-3 rounded-xl font-semibold shadow hover:bg-blue-50 transition duration-150 ease-in-out">
                            Laporan Keuangan Detail
                        </a>
                    </div>
                </div>
            </div>

            <!-- Financial KPI Grid -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <!-- Consolidated Revenue -->
                <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm flex flex-col justify-between relative overflow-hidden transition hover:shadow-md">
                    <div class="absolute -right-3 -top-3 w-16 h-16 bg-emerald-50 rounded-full flex items-center justify-center text-emerald-500 opacity-70">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <span class="text-xs text-gray-400 font-semibold uppercase tracking-wider">Total Pendapatan</span>
                    <h3 id="total-revenue" class="text-2xl font-black text-gray-900 mt-2 transition duration-300">
                        Rp {{ number_format($totalRevenue, 2, ',', '.') }}
                    </h3>
                    <span class="text-xs text-emerald-600 mt-4 flex items-center gap-1 font-medium">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        Akumulasi seluruh cabang
                    </span>
                </div>

                <!-- Consolidated Expenses -->
                <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm flex flex-col justify-between relative overflow-hidden transition hover:shadow-md">
                    <div class="absolute -right-3 -top-3 w-16 h-16 bg-rose-50 rounded-full flex items-center justify-center text-rose-500 opacity-70">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 11l3-3m0 0l3 3m-3-3v8m0-13a9 9 0 110 18 9 9 0 010-18z"></path>
                        </svg>
                    </div>
                    <span class="text-xs text-gray-400 font-semibold uppercase tracking-wider">Total Belanja Stok</span>
                    <h3 id="total-expense" class="text-2xl font-black text-gray-900 mt-2 transition duration-300">
                        Rp {{ number_format($totalExpense, 2, ',', '.') }}
                    </h3>
                    <span class="text-xs text-rose-600 mt-4 flex items-center gap-1 font-medium">
                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500 animate-pulse"></span>
                        Uang keluar belanja stok
                    </span>
                </div>

                <!-- Consolidated Gross Profit -->
                <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm flex flex-col justify-between relative overflow-hidden transition hover:shadow-md">
                    <div id="gross-profit-icon-container" class="absolute -right-3 -top-3 w-16 h-16 rounded-full flex items-center justify-center opacity-70 {{ $grossProfit >= 0 ? 'bg-teal-50 text-teal-500' : 'bg-red-50 text-red-500' }}">
                        @if ($grossProfit >= 0)
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                            </svg>
                        @else
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path>
                            </svg>
                        @endif
                    </div>
                    <span class="text-xs text-gray-400 font-semibold uppercase tracking-wider">Gross Profit</span>
                    <h3 id="gross-profit" class="text-2xl font-black mt-2 transition duration-300 {{ $grossProfit >= 0 ? 'text-teal-600' : 'text-red-600' }}">
                        Rp {{ number_format($grossProfit, 2, ',', '.') }}
                    </h3>
                    <span id="gross-profit-status" class="text-xs mt-4 font-semibold transition duration-300 {{ $grossProfit >= 0 ? 'text-teal-600' : 'text-red-500' }}">
                        {{ $grossProfit >= 0 ? 'Surplus Penjualan' : 'Defisit Keuangan' }}
                    </span>
                </div>

                <!-- Consolidated Profit Margin -->
                <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm flex flex-col justify-between relative overflow-hidden transition hover:shadow-md">
                    <div class="absolute -right-3 -top-3 w-16 h-16 bg-indigo-50 rounded-full flex items-center justify-center text-indigo-500 opacity-70">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <span class="text-xs text-gray-400 font-semibold uppercase tracking-wider">Profit Margin</span>
                    <h3 id="profit-margin" class="text-2xl font-black text-gray-900 mt-2 transition duration-300">
                        {{ number_format($profitMargin, 2, ',', '.') }}%
                    </h3>
                    @php
                        $marginStatus = 'Rugi';
                        $marginColor = 'text-red-600';
                        if ($profitMargin > 20) {
                            $marginStatus = 'Sangat Sehat';
                            $marginColor = 'text-emerald-600';
                        } elseif ($profitMargin >= 10) {
                            $marginStatus = 'Stabil';
                            $marginColor = 'text-blue-600';
                        } elseif ($profitMargin >= 0) {
                            $marginStatus = 'Waspada';
                            $marginColor = 'text-amber-500';
                        }
                    @endphp
                    <span id="profit-margin-status" class="text-xs mt-4 font-bold transition duration-300 {{ $marginColor }}">
                        Status: {{ $marginStatus }}
                    </span>
                </div>
            </div>

            <!-- Highlights & Dynamic Overview -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                <!-- Best Branch Spotlight Card -->
                <div class="bg-gradient-to-br from-emerald-50 to-white border border-emerald-100 rounded-2xl p-6 shadow-sm relative overflow-hidden">
                    <div class="absolute -right-6 -bottom-6 text-emerald-100 opacity-20 transform rotate-12">
                        <svg class="w-40 h-40" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                        </svg>
                    </div>
                    <div class="flex items-center gap-3 mb-4">
                        <span class="p-2 bg-emerald-600 text-white rounded-lg">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                            </svg>
                        </span>
                        <h4 class="text-sm font-bold text-gray-800 uppercase tracking-wider">Cabang Terbaik (Gross Profit)</h4>
                    </div>
                    <div id="best-branch-container">
                        @if ($bestBranch)
                            <h3 id="best-branch-name" class="text-2xl font-black text-gray-900 transition duration-300">{{ $bestBranch['branch']->name }}</h3>
                            <p id="best-branch-city" class="text-xs text-gray-500 mt-1">Kota: {{ $bestBranch['branch']->city }} | {{ $bestBranch['branch']->address }}</p>
                            
                            <div class="grid grid-cols-2 gap-4 mt-6">
                                <div>
                                    <span class="text-xs text-gray-400 block font-semibold">Gross Profit</span>
                                    <span id="best-branch-gp" class="text-base font-bold text-emerald-600 transition duration-300">Rp {{ number_format($bestBranch['gross_profit'], 2, ',', '.') }}</span>
                                </div>
                                <div>
                                    <span class="text-xs text-gray-400 block font-semibold">Profit Margin</span>
                                    <span id="best-branch-margin" class="text-base font-bold text-gray-700 transition duration-300">{{ number_format($bestBranch['margin'], 2, ',', '.') }}%</span>
                                </div>
                            </div>
                        @else
                            <p id="best-branch-empty" class="text-gray-400 text-sm mt-4">Belum ada data transaksi untuk menentukan cabang terbaik.</p>
                        @endif
                    </div>
                </div>

                <!-- Worst Branch Spotlight Card -->
                <div class="bg-gradient-to-br from-rose-50 to-white border border-rose-100 rounded-2xl p-6 shadow-sm relative overflow-hidden">
                    <div class="absolute -right-6 -bottom-6 text-rose-100 opacity-20 transform rotate-12">
                        <svg class="w-40 h-40" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <div class="flex items-center gap-3 mb-4">
                        <span class="p-2 bg-rose-600 text-white rounded-lg">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                        </span>
                        <h4 class="text-sm font-bold text-gray-800 uppercase tracking-wider">Cabang Terburuk (Gross Profit)</h4>
                    </div>
                    <div id="worst-branch-container">
                        @if ($worstBranch)
                            <h3 id="worst-branch-name" class="text-2xl font-black text-gray-900 transition duration-300">{{ $worstBranch['branch']->name }}</h3>
                            <p id="worst-branch-city" class="text-xs text-gray-500 mt-1">Kota: {{ $worstBranch['branch']->city }} | {{ $worstBranch['branch']->address }}</p>
                            
                            <div class="grid grid-cols-2 gap-4 mt-6">
                                <div>
                                    <span class="text-xs text-gray-400 block font-semibold">Gross Profit</span>
                                    <span id="worst-branch-gp" class="text-base font-bold text-rose-600 transition duration-300">Rp {{ number_format($worstBranch['gross_profit'], 2, ',', '.') }}</span>
                                </div>
                                <div>
                                    <span class="text-xs text-gray-400 block font-semibold">Profit Margin</span>
                                    <span id="worst-branch-margin" class="text-base font-bold text-gray-700 transition duration-300">{{ number_format($worstBranch['margin'], 2, ',', '.') }}%</span>
                                </div>
                            </div>
                        @else
                            <p id="worst-branch-empty" class="text-gray-400 text-sm mt-4">Belum ada data transaksi untuk menentukan cabang terburuk.</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- General Stats & Menu Shortcuts -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Info Section -->
                <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm lg:col-span-2">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Informasi SIKEMA</h3>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        Sistem Informasi Pelaporan Keuangan Multi Cabang (SIKEMA) membantu Anda memonitoring pendapatan serta belanja stok seluruh cabang secara konsolidatif. Panel ini memadukan data dari seluruh unit toko cabang guna mendukung pengambilan kebijakan bisnis secara cepat dan efisien.
                    </p>
                    
                    <div class="grid grid-cols-2 gap-4 mt-6">
                        <!-- Total Branches Info -->
                        <div class="bg-gray-50 p-4 rounded-xl flex items-center gap-3">
                            <div class="p-2 bg-blue-100 text-blue-600 rounded-lg">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                            </div>
                            <div>
                                <span class="text-xs text-gray-400 block font-semibold">Total Cabang</span>
                                <span class="text-lg font-black text-gray-800">{{ \App\Models\Branch::count() }} Cabang</span>
                            </div>
                        </div>

                        <!-- Total Staff Info -->
                        <div class="bg-gray-50 p-4 rounded-xl flex items-center gap-3">
                            <div class="p-2 bg-green-100 text-green-600 rounded-lg">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <span class="text-xs text-gray-400 block font-semibold">Total Karyawan</span>
                                <span class="text-lg font-black text-gray-800">{{ \App\Models\User::count() }} User</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Shortcuts Section -->
                <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Pintasan Menu</h3>
                    <ul class="space-y-3">
                        <li>
                            <a href="{{ route('owner.reports.index') }}" class="flex items-center justify-between p-3 bg-gray-50 rounded-xl hover:bg-blue-50 hover:text-blue-700 transition duration-150">
                                <span class="font-medium text-sm">Laporan Keuangan</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('branches.index') }}" class="flex items-center justify-between p-3 bg-gray-50 rounded-xl hover:bg-blue-50 hover:text-blue-700 transition duration-150">
                                <span class="font-medium text-sm">Kelola Cabang Toko</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('owner.users.index') }}" class="flex items-center justify-between p-3 bg-gray-50 rounded-xl hover:bg-blue-50 hover:text-blue-700 transition duration-150">
                                <span class="font-medium text-sm">Kelola Administrator</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- AJAX Polling Script Block -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const pollingInterval = 8000; // Poll data every 8 seconds

            // Formatter helpers
            function formatRupiah(value) {
                return 'Rp ' + new Intl.NumberFormat('id-ID', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                }).format(value);
            }

            function formatMargin(value) {
                return new Intl.NumberFormat('id-ID', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                }).format(value) + '%';
            }

            // Updates text with a micro-pulse animation if the value has changed
            function updateElement(el, newText, newClasses = null) {
                if (el && el.innerText.trim() !== newText.trim()) {
                    el.innerText = newText;
                    if (newClasses) {
                        el.className = newClasses;
                    }
                    
                    // Restart CSS pulse animation
                    el.classList.remove('highlight-update');
                    void el.offsetWidth; // Force layout reflow
                    el.classList.add('highlight-update');
                }
            }

            function fetchDashboardUpdates() {
                fetch('{{ route('owner.dashboard.api-data') }}')
                    .then(response => {
                        if (!response.ok) throw new Error('Network response was not ok');
                        return response.json();
                    })
                    .then(data => {
                        // 1. Total Revenue Card
                        updateElement(
                            document.getElementById('total-revenue'),
                            formatRupiah(data.totalRevenue)
                        );

                        // 2. Total Expense Card
                        updateElement(
                            document.getElementById('total-expense'),
                            formatRupiah(data.totalExpense)
                        );

                        // 3. Gross Profit Card
                        const gpEl = document.getElementById('gross-profit');
                        const gpStatusEl = document.getElementById('gross-profit-status');
                        const gpIconContainer = document.getElementById('gross-profit-icon-container');
                        const formattedGP = formatRupiah(data.grossProfit);
                        const gpStatusText = data.grossProfit >= 0 ? 'Surplus Penjualan' : 'Defisit Keuangan';

                        if (data.grossProfit >= 0) {
                            updateElement(gpEl, formattedGP, 'text-2xl font-black mt-2 text-teal-600 transition duration-300');
                            updateElement(gpStatusEl, gpStatusText, 'text-xs mt-4 font-semibold text-teal-600 transition duration-300');
                            if (gpIconContainer) {
                                gpIconContainer.className = "absolute -right-3 -top-3 w-16 h-16 rounded-full flex items-center justify-center opacity-70 bg-teal-50 text-teal-500";
                                gpIconContainer.innerHTML = `<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>`;
                            }
                        } else {
                            updateElement(gpEl, formattedGP, 'text-2xl font-black mt-2 text-red-600 transition duration-300');
                            updateElement(gpStatusEl, gpStatusText, 'text-xs mt-4 font-semibold text-red-500 transition duration-300');
                            if (gpIconContainer) {
                                gpIconContainer.className = "absolute -right-3 -top-3 w-16 h-16 rounded-full flex items-center justify-center opacity-70 bg-red-50 text-red-500";
                                gpIconContainer.innerHTML = `<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path></svg>`;
                            }
                        }

                        // 4. Profit Margin Card
                        const marginEl = document.getElementById('profit-margin');
                        const marginStatusEl = document.getElementById('profit-margin-status');
                        updateElement(marginEl, formatMargin(data.profitMargin));

                        let marginStatusText = 'Status: Rugi';
                        let marginStatusClasses = 'text-xs mt-4 font-bold text-red-600 transition duration-300';
                        if (data.profitMargin > 20) {
                            marginStatusText = 'Status: Sangat Sehat';
                            marginStatusClasses = 'text-xs mt-4 font-bold text-emerald-600 transition duration-300';
                        } else if (data.profitMargin >= 10) {
                            marginStatusText = 'Status: Stabil';
                            marginStatusClasses = 'text-xs mt-4 font-bold text-blue-600 transition duration-300';
                        } else if (data.profitMargin >= 0) {
                            marginStatusText = 'Status: Waspada';
                            marginStatusClasses = 'text-xs mt-4 font-bold text-amber-500 transition duration-300';
                        }
                        updateElement(marginStatusEl, marginStatusText, marginStatusClasses);

                        // 5. Best Branch Spotlight Card
                        const bestContainer = document.getElementById('best-branch-container');
                        if (data.bestBranch) {
                            if (document.getElementById('best-branch-name')) {
                                updateElement(document.getElementById('best-branch-name'), data.bestBranch.branch.name);
                                updateElement(document.getElementById('best-branch-city'), `Kota: ${data.bestBranch.branch.city} | ${data.bestBranch.branch.address}`);
                                updateElement(document.getElementById('best-branch-gp'), formatRupiah(data.bestBranch.gross_profit));
                                updateElement(document.getElementById('best-branch-margin'), formatMargin(data.bestBranch.margin));
                            } else {
                                bestContainer.innerHTML = `
                                    <h3 id="best-branch-name" class="text-2xl font-black text-gray-900 transition duration-300">${data.bestBranch.branch.name}</h3>
                                    <p id="best-branch-city" class="text-xs text-gray-500 mt-1">Kota: ${data.bestBranch.branch.city} | ${data.bestBranch.branch.address}</p>
                                    
                                    <div class="grid grid-cols-2 gap-4 mt-6">
                                        <div>
                                            <span class="text-xs text-gray-400 block font-semibold">Gross Profit</span>
                                            <span id="best-branch-gp" class="text-base font-bold text-emerald-600 transition duration-300">${formatRupiah(data.bestBranch.gross_profit)}</span>
                                        </div>
                                        <div>
                                            <span class="text-xs text-gray-400 block font-semibold">Profit Margin</span>
                                            <span id="best-branch-margin" class="text-base font-bold text-gray-700 transition duration-300">${formatMargin(data.bestBranch.margin)}</span>
                                        </div>
                                    </div>
                                `;
                            }
                        } else {
                            if (!document.getElementById('best-branch-empty')) {
                                bestContainer.innerHTML = `<p id="best-branch-empty" class="text-gray-400 text-sm mt-4">Belum ada data transaksi untuk menentukan cabang terbaik.</p>`;
                            }
                        }

                        // 6. Worst Branch Spotlight Card
                        const worstContainer = document.getElementById('worst-branch-container');
                        if (data.worstBranch) {
                            if (document.getElementById('worst-branch-name')) {
                                updateElement(document.getElementById('worst-branch-name'), data.worstBranch.branch.name);
                                updateElement(document.getElementById('worst-branch-city'), `Kota: ${data.worstBranch.branch.city} | ${data.worstBranch.branch.address}`);
                                updateElement(document.getElementById('worst-branch-gp'), formatRupiah(data.worstBranch.gross_profit));
                                updateElement(document.getElementById('worst-branch-margin'), formatMargin(data.worstBranch.margin));
                            } else {
                                worstContainer.innerHTML = `
                                    <h3 id="worst-branch-name" class="text-2xl font-black text-gray-900 transition duration-300">${data.worstBranch.branch.name}</h3>
                                    <p id="worst-branch-city" class="text-xs text-gray-500 mt-1">Kota: ${data.worstBranch.branch.city} | ${data.worstBranch.branch.address}</p>
                                    
                                    <div class="grid grid-cols-2 gap-4 mt-6">
                                        <div>
                                            <span class="text-xs text-gray-400 block font-semibold">Gross Profit</span>
                                            <span id="worst-branch-gp" class="text-base font-bold text-rose-600 transition duration-300">${formatRupiah(data.worstBranch.gross_profit)}</span>
                                        </div>
                                        <div>
                                            <span class="text-xs text-gray-400 block font-semibold">Profit Margin</span>
                                            <span id="worst-branch-margin" class="text-base font-bold text-gray-700 transition duration-300">${formatMargin(data.worstBranch.margin)}</span>
                                        </div>
                                    </div>
                                `;
                            }
                        } else {
                            if (!document.getElementById('worst-branch-empty')) {
                                worstContainer.innerHTML = `<p id="worst-branch-empty" class="text-gray-400 text-sm mt-4">Belum ada data transaksi untuk menentukan cabang terburuk.</p>`;
                            }
                        }
                    })
                    .catch(err => console.error('Error fetching dashboard updates:', err));
            }

            // Start polling loop
            setInterval(fetchDashboardUpdates, pollingInterval);
        });
    </script>
</x-app-layout>
