<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelola Cabang Toko') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Header Section -->
            <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 mb-6">
                <div>
                    <h3 class="text-2xl font-bold text-gray-900">Cabang Toko SIKEMA</h3>
                    <p class="text-sm text-gray-500">
                        Kelola data operasional seluruh cabang toko Anda. Menambah, mengedit, atau menghapus cabang.
                    </p>
                </div>
                <div>
                    <a href="{{ route('branches.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2.5 rounded-xl font-semibold text-sm shadow transition duration-150 inline-flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Tambah Cabang
                    </a>
                </div>
            </div>

            <!-- Success Alert -->
            @if (session('success'))
                <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-800 rounded-xl flex items-center gap-3">
                    <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="font-medium text-sm">{{ session('success') }}</span>
                </div>
            @endif

            <!-- Branches Table Card -->
            <div class="bg-white overflow-hidden shadow-sm border border-gray-100 rounded-2xl">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 text-gray-500 text-xs font-semibold uppercase tracking-wider border-b border-gray-100">
                                <th class="p-4 pl-6">Nama Cabang</th>
                                <th class="p-4">Kota</th>
                                <th class="p-4">Alamat Lengkap</th>
                                <th class="p-4 pr-6 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50 text-sm text-gray-700">
                            @forelse ($branches as $branch)
                                <tr class="hover:bg-gray-50/50 transition">
                                    <!-- Nama Cabang -->
                                    <td class="p-4 pl-6">
                                        <div class="font-bold text-gray-900 text-base">
                                            {{ $branch->name }}
                                        </div>
                                        <div class="text-xs text-gray-400 mt-0.5">
                                            ID Cabang: {{ $branch->id }}
                                        </div>
                                    </td>
                                    <!-- Kota -->
                                    <td class="p-4">
                                        <span class="px-3 py-1 text-xs font-bold rounded-full bg-blue-50 text-blue-700 border border-blue-100">
                                            {{ $branch->city ?? 'Belum Diatur' }}
                                        </span>
                                    </td>
                                    <!-- Alamat -->
                                    <td class="p-4 text-gray-500 max-w-sm truncate" title="{{ $branch->address }}">
                                        {{ $branch->address ?? '-' }}
                                    </td>
                                    <!-- Aksi -->
                                    <td class="p-4 pr-6 text-right">
                                        <div class="flex items-center justify-end gap-3">
                                            <a href="{{ route('branches.edit', $branch->id) }}" class="text-blue-600 hover:text-blue-900 font-semibold text-sm transition">
                                                Edit
                                            </a>
                                            <form method="POST" action="{{ route('branches.destroy', $branch->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus cabang {{ $branch->name }}? Semua data user admin, pendapatan, dan pengeluaran terkait pada cabang ini juga akan dihapus permanen!')" class="inline-block m-0">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900 font-semibold text-sm transition focus:outline-none">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center p-12 text-gray-400">
                                        <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                        </svg>
                                        Belum ada data cabang toko yang terdaftar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>