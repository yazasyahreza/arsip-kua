@php
    $namaKategori = \App\Support\Kategori::nama($kategori);
    $judulHalaman = ($arsip ? 'Ubah' : 'Tambah') . ' Arsip ' . $namaKategori;
@endphp
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $judulHalaman }}</h2>
    </x-slot>

    <div class="py-4 sm:py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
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

                <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <a href="{{ route('arsip.index') }}"
                       class="inline-flex h-11 w-full items-center justify-center whitespace-nowrap rounded-lg px-5 text-sm font-semibold transition focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2 sm:w-auto border border-gray-300 bg-white text-gray-600 hover:bg-gray-50">Batal</a>
                    <div class="flex flex-col-reverse gap-3 sm:flex-row">
                        @unless ($arsip)
                            <button type="submit" name="lanjut" value="tambah"
                                    class="inline-flex h-11 w-full items-center justify-center whitespace-nowrap rounded-lg px-5 text-sm font-semibold transition focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2 sm:w-auto border border-emerald-700 bg-white text-emerald-800 hover:bg-emerald-50">
                                Simpan dan tambah lagi
                            </button>
                        @endunless
                        <button type="submit"
                                class="inline-flex h-11 w-full items-center justify-center whitespace-nowrap rounded-lg px-5 text-sm font-semibold transition focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2 sm:w-auto bg-[#0F3D2E] text-white hover:bg-emerald-900">Simpan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
