<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Data Cabang
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4">

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-200 text-green-800 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <a href="{{ route('branches.create') }}"
               class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded inline-block transition duration-150">
                Tambah Cabang
            </a>

            <div class="mt-4 bg-white shadow rounded p-4">
                <table class="w-full border">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="p-2 border">Nama</th>
                            <th class="p-2 border">Kota</th>
                            <th class="p-2 border">Alamat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($branches as $branch)
                            <tr>
                                <td class="border p-2">{{ $branch->name }}</td>
                                <td class="border p-2">{{ $branch->city }}</td>
                                <td class="border p-2">{{ $branch->address }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center p-4">
                                    Belum ada data cabang
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>