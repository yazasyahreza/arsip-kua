@php
    $saya = auth()->user();
    $labelPeran = $saya->labelPeran();

    // Warna dan ikon tiap kategori
    $tampilan = [
        'nikah' => [
            'bg-rose-50 text-rose-600',
            'M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z',
        ],
        'wakaf' => [
            'bg-amber-50 text-amber-600',
            'M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z',
        ],
        'masjid' => [
            'bg-emerald-50 text-emerald-700',
            'M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0 0 12 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75Z',
        ],
        'majelis' => [
            'bg-sky-50 text-sky-600',
            'M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z',
        ],
    ];
@endphp
<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-[#0F3D2E] leading-tight">Dashboard</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if (session('status'))
                <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-green-800">{{ session('status') }}
                </div>
            @endif

            {{-- Sambutan --}}
            <div class="bg-[#0F3D2E] garis-register rounded-2xl p-6 text-white shadow-lg sm:p-8">
                <div class="flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm text-emerald-200">{{ now()->translatedFormat('l, j F Y') }}</p>
                        <h1 class="mt-1 text-2xl font-extrabold sm:text-3xl">Selamat datang, {{ $saya->name }}</h1>
                        <div class="mt-4 flex flex-wrap gap-2 text-xs font-semibold">
                            <span class="rounded-full bg-amber-400 px-3 py-1 text-[#0F3D2E]">{{ $labelPeran }}</span>
                            <span
                                class="rounded-full bg-white/10 px-3 py-1 ring-1 ring-white/20">{{ $saya->kua->nama ?? 'Semua KUA' }}</span>
                        </div>
                    </div>
                    <div class="flex gap-3">
                        <div class="rounded-xl bg-white/10 px-6 py-4 text-center ring-1 ring-white/20">
                            <p class="text-3xl font-extrabold">{{ $total }}</p>
                            <p class="text-xs text-emerald-100">Total arsip</p>
                        </div>
                        <div class="rounded-xl bg-white/10 px-6 py-4 text-center ring-1 ring-white/20">
                            <p class="text-3xl font-extrabold">{{ $bulanIni }}</p>
                            <p class="text-xs text-emerald-100">Bulan ini</p>
                        </div>
                    </div>
                </div>
            </div>

            @if ($saya->isPetugas() && !$saya->bisaMengelolaArsip())
                <div class="rounded-xl border border-amber-300 bg-amber-50 p-4 text-amber-900">
                    Anda belum diberi bidang tugas. Silakan hubungi Kepala KUA agar bisa mengolah arsip.
                </div>
            @endif

            {{-- Jumlah per kategori --}}
            <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
                @foreach ($kategori as $k)
                    <a href="{{ route('arsip.index', ['kategori' => $k['slug']]) }}"
                        class="group rounded-2xl bg-white p-5 shadow-sm ring-1 ring-emerald-900/5 transition hover:-translate-y-0.5 hover:shadow-md">
                        <span
                            class="flex h-11 w-11 items-center justify-center rounded-xl {{ $tampilan[$k['slug']][0] }}">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.6"
                                stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="{{ $tampilan[$k['slug']][1] }}" />
                            </svg>
                        </span>
                        <p class="mt-4 text-3xl font-extrabold text-gray-900">{{ $k['total'] }}</p>
                        <p class="text-sm text-gray-600 group-hover:text-emerald-800">{{ $k['nama'] }}</p>
                    </a>
                @endforeach
            </div>

            {{-- Menu cepat --}}
            <div class="grid gap-4 lg:grid-cols-2">
                @if ($saya->bisaMengelolaArsip())
                    <x-kartu-menu :href="route('arsip.pilih')" judul="Tambah arsip" :deskripsi="'Input arsip ' .
                        \App\Support\Kategori::nama($saya->bidang) .
                        ' beserta lokasi penyimpanannya.'">
                        <x-slot name="ikon">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="h-7 w-7" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                        </x-slot>
                    </x-kartu-menu>
                @endif

                <x-kartu-menu :href="route('arsip.index')" judul="Data arsip"
                    deskripsi="Cari arsip berdasarkan nama, nomor akta, NIK, nomor seri, atau lokasi penyimpanan.">
                    <x-slot name="ikon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="h-7 w-7" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2.25 12.75V12A2.25 2.25 0 0 1 4.5 9.75h15A2.25 2.25 0 0 1 21.75 12v.75m-8.69-6.44-2.12-2.12a1.5 1.5 0 0 0-1.061-.44H4.5A2.25 2.25 0 0 0 2.25 6v12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9a2.25 2.25 0 0 0-2.25-2.25h-5.379a1.5 1.5 0 0 1-1.06-.44Z" />
                        </svg>
                    </x-slot>
                </x-kartu-menu>

                @if ($saya->bisaMengelolaAkun())
                    <x-kartu-menu :href="route('pengguna.index')" judul="Kelola pengguna"
                        deskripsi="Buat akun petugas, atur ulang kata sandi, dan nonaktifkan akun.">
                        <x-slot name="ikon">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="h-7 w-7" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                            </svg>
                        </x-slot>
                    </x-kartu-menu>
                @endif
            </div>

            {{-- Arsip terbaru --}}
            <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-emerald-900/5">
                <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
                    <h3 class="font-bold text-[#0F3D2E]">Arsip terbaru</h3>
                    <a href="{{ route('arsip.index') }}"
                        class="text-sm font-semibold text-emerald-700 hover:text-emerald-900">Lihat semua &rarr;</a>
                </div>
                @forelse ($terbaru as $a)
                    @php $slug = \App\Support\Kategori::slugDariKode($a->jenisArsip->kode); @endphp
                    <a href="{{ route('arsip.show', ['kategori' => $slug, 'arsip' => $a->id]) }}"
                        class="flex items-center justify-between gap-4 border-b border-gray-50 px-6 py-3.5 transition last:border-0 hover:bg-emerald-50/50">
                        <div class="min-w-0">
                            <p class="truncate font-semibold text-gray-900">{{ $a->judul }}</p>
                            <p class="text-sm text-gray-500">{{ $a->jenisArsip->nama }} &middot; Lokasi:
                                {{ $a->lokasi_penyimpanan }}</p>
                        </div>
                        <span class="shrink-0 text-xs text-gray-400">{{ $a->created_at->format('d/m/Y') }}</span>
                    </a>
                @empty
                    <p class="px-6 py-10 text-center text-sm text-gray-500">Belum ada arsip.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
