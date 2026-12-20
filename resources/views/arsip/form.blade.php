@php
    $namaKategori = \App\Support\Kategori::nama($kategori);
    $judulHalaman = ($arsip ? 'Ubah' : 'Tambah') . ' Arsip ' . $namaKategori;
@endphp
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $judulHalaman }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="mb-4 p-4 bg-red-50 border border-red-200 text-red-800 rounded text-sm">
                    Ada isian yang belum sesuai. Periksa kolom yang diberi pesan merah di bawah.
                </div>
            @endif

            <form method="POST"
                  action="{{ $arsip ? route('arsip.update', ['kategori' => $kategori, 'arsip' => $arsip->id]) : route('arsip.store', $kategori) }}"
                  class="space-y-6">
                @csrf
                @if ($arsip)
                    @method('PUT')
                @endif

                @include('arsip.form._umum')
                @include('arsip.form._' . $kategori)

                <div class="flex flex-wrap items-center justify-between gap-3">
                    <a href="{{ $arsip ? route('arsip.show', ['kategori' => $kategori, 'arsip' => $arsip->id]) : route('arsip.pilih') }}"
                       class="text-sm text-gray-600 underline">Batal</a>
                    <div class="flex gap-3">
                        @unless ($arsip)
                            <button type="submit" name="lanjut" value="tambah"
                                    class="px-4 py-2 bg-white border border-gray-300 rounded-md text-xs font-semibold uppercase tracking-widest text-gray-700 hover:bg-gray-50">
                                Simpan dan tambah lagi
                            </button>
                        @endunless
                        <x-primary-button>Simpan</x-primary-button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
