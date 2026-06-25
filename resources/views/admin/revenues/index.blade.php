<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelola Pendapatan Cabang') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Header Section -->
            <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 mb-6">
                <div>
                    <h3 class="text-lg font-bold text-gray-900">
                        Daftar Pendapatan - {{ auth()->user()->branch?->name ?? 'Semua Cabang' }}
                    </h3>
                    <p class="text-sm text-gray-500">
                        Catat dan pantau seluruh pemasukan operasional cabang Anda di sini.
                    </p>
                </div>
                <div>
                    <a href="{{ route('admin.revenues.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2.5 rounded-xl font-semibold text-sm shadow transition duration-150 inline-flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Catat Pendapatan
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

            <!-- Revenues Table Card -->
            <div class="bg-white overflow-hidden shadow-sm border border-gray-100 rounded-2xl">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 text-gray-500 text-xs font-semibold uppercase tracking-wider border-b border-gray-100">
                                <th class="p-4 pl-6">Tanggal</th>
                                <th class="p-4">Nominal</th>
                                <th class="p-4">Catatan</th>
                                <th class="p-4 pr-6 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50 text-sm text-gray-700">
                            @forelse ($revenues as $revenue)
                                <tr class="hover:bg-gray-50/50 transition">
                                    <td class="p-4 pl-6">
                                        <div class="font-medium text-gray-900">
                                            {{ $revenue->revenue_date->translatedFormat('d F Y') }}
                                        </div>
                                        <div class="text-xs text-gray-400">
                                            Dibuat: {{ $revenue->created_at->diffForHumans() }}
                                        </div>
                                    </td>
                                    <td class="p-4">
                                        <span class="font-bold text-green-600 text-base">
                                            Rp {{ number_format($revenue->amount, 2, ',', '.') }}
                                        </span>
                                    </td>
                                    <td class="p-4 text-gray-500 max-w-xs truncate" title="{{ $revenue->notes }}">
                                        {{ $revenue->notes ?? '-' }}
                                    </td>
                                    <td class="p-4 pr-6 text-right flex items-center justify-end gap-3">
                                        <a href="{{ route('admin.revenues.edit', $revenue->id) }}" class="text-blue-600 hover:text-blue-900 font-semibold text-sm transition">
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('admin.revenues.destroy', $revenue->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus catatan pendapatan ini?')" class="inline-block m-0">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900 font-semibold text-sm transition focus:outline-none">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center p-12 text-gray-400">
                                        <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        Belum ada catatan pendapatan untuk cabang Anda.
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
