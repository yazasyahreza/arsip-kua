<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tambah Arsip: Pilih Kategori</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <p class="mb-6 text-sm text-gray-600">Setiap kategori memiliki isian yang berbeda. Pilih kategori arsip yang akan dimasukkan.</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach ($daftar as $slug => $info)
                    <a href="{{ route('arsip.create', $slug) }}"
                       class="group block bg-white border border-gray-200 sm:rounded-lg p-6 shadow-sm transition hover:shadow-md hover:border-indigo-400 hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <p class="font-semibold text-gray-900 group-hover:text-indigo-700">{{ $info['nama'] }}</p>
                        <p class="mt-1 text-sm text-gray-600">{{ $info['deskripsi'] }}</p>
                        <p class="mt-4 text-sm font-medium text-indigo-600">Pilih &rarr;</p>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
