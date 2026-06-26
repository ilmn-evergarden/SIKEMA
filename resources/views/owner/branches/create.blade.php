<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Cabang Baru') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Back to index link -->
            <div class="mb-6">
                <a href="{{ route('branches.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-800 inline-flex items-center gap-1.5 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Kembali ke Daftar Cabang
                </a>
            </div>

            <!-- Form Card -->
            <div class="bg-white overflow-hidden shadow-sm border border-gray-100 rounded-2xl p-6 sm:p-8">
                <form method="POST" action="{{ route('branches.store') }}" class="space-y-6">
                    @csrf

                    <!-- Nama Cabang -->
                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Nama Cabang</label>
                        <input type="text" 
                               name="name" 
                               id="name" 
                               value="{{ old('name') }}" 
                               required 
                               maxlength="100"
                               placeholder="Contoh: Cabang Jakarta Pusat"
                               class="w-full border-gray-200 focus:border-blue-500 focus:ring-blue-500 rounded-xl shadow-sm transition p-3 @error('name') border-red-300 ring-red-200 @enderror">
                        @error('name')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Kota -->
                    <div>
                        <label for="city" class="block text-sm font-semibold text-gray-700 mb-2">Kota</label>
                        <input type="text" 
                               name="city" 
                               id="city" 
                               value="{{ old('city') }}" 
                               maxlength="100"
                               placeholder="Contoh: Jakarta"
                               class="w-full border-gray-200 focus:border-blue-500 focus:ring-blue-500 rounded-xl shadow-sm transition p-3 @error('city') border-red-300 ring-red-200 @enderror">
                        @error('city')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Alamat -->
                    <div>
                        <label for="address" class="block text-sm font-semibold text-gray-700 mb-2">Alamat Lengkap</label>
                        <textarea name="address" 
                                  id="address" 
                                  rows="4" 
                                  placeholder="Masukkan alamat lengkap cabang toko..."
                                  class="w-full border-gray-200 focus:border-blue-500 focus:ring-blue-500 rounded-xl shadow-sm transition p-3 @error('address') border-red-300 ring-red-200 @enderror">{{ old('address') }}</textarea>
                        @error('address')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Form Actions -->
                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-50">
                        <a href="{{ route('branches.index') }}" class="px-5 py-3 text-sm font-semibold text-gray-700 hover:bg-gray-100 rounded-xl transition">
                            Batal
                        </a>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl font-semibold text-sm shadow transition">
                            Simpan Cabang
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>