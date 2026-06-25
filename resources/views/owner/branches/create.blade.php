<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Cabang
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto px-4">
            <form action="{{ route('branches.store') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label>Nama Cabang</label>
                    <input type="text" name="name" class="w-full border rounded p-2">
                </div>

                <div class="mb-4">
                    <label>Kota</label>
                    <input type="text" name="city" class="w-full border rounded p-2">
                </div>

                <div class="mb-4">
                    <label>Alamat</label>
                    <textarea name="address" class="w-full border rounded p-2"></textarea>
                </div>

                <button class="bg-green-500 text-white px-4 py-2 rounded">
                    Simpan
                </button>
            </form>
        </div>
    </div>
</x-app-layout>