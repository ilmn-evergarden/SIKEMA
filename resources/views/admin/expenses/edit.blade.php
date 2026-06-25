<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ubah Catatan Pengeluaran Stok') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="mb-6">
                <a href="{{ route('admin.expenses.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-800 inline-flex items-center gap-1.5 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Kembali ke Daftar Pengeluaran
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm border border-gray-100 rounded-2xl p-6 sm:p-8">
                <form method="POST" action="{{ route('admin.expenses.update', $expense->id) }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Expense Date Field -->
                    <div>
                        <label for="expense_date" class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Pengeluaran</label>
                        <input type="date" 
                               name="expense_date" 
                               id="expense_date" 
                               value="{{ old('expense_date', $expense->expense_date->format('Y-m-d')) }}" 
                               required 
                               class="w-full border-gray-200 focus:border-blue-500 focus:ring-blue-500 rounded-xl shadow-sm transition p-3 @error('expense_date') border-red-300 ring-red-200 @enderror">
                        @error('expense_date')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Amount Field -->
                    <div>
                        <label for="amount" class="block text-sm font-semibold text-gray-700 mb-2">Nominal Pengeluaran (Rp)</label>
                        <div class="relative rounded-xl shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-gray-500 sm:text-sm">Rp</span>
                            </div>
                            <input type="number" 
                                   name="amount" 
                                   id="amount" 
                                   step="0.01" 
                                   min="0.01"
                                   value="{{ old('amount', $expense->amount) }}" 
                                   required 
                                   class="w-full border-gray-200 focus:border-blue-500 focus:ring-blue-500 rounded-xl transition pl-10 p-3 @error('amount') border-red-300 ring-red-200 @enderror"
                                   placeholder="Contoh: 1500000">
                        </div>
                        <p class="mt-1 text-xs text-gray-400">Masukkan nominal tanpa tanda baca (misal: 1500000). Nilai wajib angka positif.</p>
                        @error('amount')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Notes Field -->
                    <div>
                        <label for="notes" class="block text-sm font-semibold text-gray-700 mb-2">Catatan / Keterangan Belanja Stok</label>
                        <textarea name="notes" 
                                  id="notes" 
                                  rows="4" 
                                  class="w-full border-gray-200 focus:border-blue-500 focus:ring-blue-500 rounded-xl shadow-sm transition p-3 @error('notes') border-red-300 ring-red-200 @enderror"
                                  placeholder="Rincian belanja stok barang toko (opsional)...">{{ old('notes', $expense->notes) }}</textarea>
                        @error('notes')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Submit Actions -->
                    <div class="flex items-center justify-end gap-3 pt-4">
                        <a href="{{ route('admin.expenses.index') }}" class="px-5 py-3 text-sm font-semibold text-gray-700 hover:bg-gray-100 rounded-xl transition">
                            Batal
                        </a>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl font-semibold text-sm shadow transition">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>
