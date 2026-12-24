@php
    $saya = auth()->user();
    $admin = $saya->isAdminKabupaten();
    $aktif = $petugas->where('is_active', true);
    $belumBertugas = $aktif->whereNull('bidang')->count();

    // Warna dan ikon tiap kategori
    $tampilan = [
        'nikah' => ['bg-rose-50 text-rose-600', 'M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z'],
        'wakaf' => ['bg-amber-50 text-amber-600', 'M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z'],
        'masjid' => ['bg-emerald-50 text-emerald-700', 'M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0 0 12 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75Z'],
        'majelis' => ['bg-sky-50 text-sky-600', 'M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z'],
    ];
@endphp
<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-[#0F3D2E] leading-tight">Dashboard</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if (session('status'))
                <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-green-800">{{ session('status') }}</div>
            @endif

            {{-- Sambutan dan angka utama --}}
            <div class="bg-[#0F3D2E] garis-register rounded-2xl p-6 text-white shadow-lg sm:p-8">
                <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <p class="text-sm text-emerald-200">{{ now()->translatedFormat('l, j F Y') }}</p>
                        <h1 class="mt-1 text-2xl font-extrabold sm:text-3xl">Selamat datang, {{ $saya->name }}</h1>
                        <p class="mt-2 text-sm text-emerald-100">{{ $saya->labelPeran() }} &middot; {{ $saya->kua->nama ?? 'Semua KUA' }}</p>
                    </div>
                    <div class="grid grid-cols-3 gap-3">
                        @foreach (['Total arsip' => $total, 'Arsip bulan ini' => $bulanIni, 'Petugas aktif' => $aktif->count()] as $label => $angka)
                            <div class="rounded-xl bg-white/10 px-4 py-4 text-center ring-1 ring-white/20 sm:px-6">
                                <p class="text-3xl font-extrabold">{{ $angka }}</p>
                                <p class="text-xs text-emerald-100">{{ $label }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Ringkasan arsip per jenis --}}
            <section>
            <h3 class="mb-3 font-bold text-[#0F3D2E]">Jumlah arsip per jenis</h3>
            <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
                @foreach ($kategori as $k)
                    <div class="flex flex-col items-center gap-2 rounded-2xl bg-white p-4 text-center shadow-sm ring-1 ring-emerald-900/5 sm:flex-row sm:gap-4 sm:p-5 sm:text-left">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl {{ $tampilan[$k['slug']][0] }}">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $tampilan[$k['slug']][1] }}" />
                            </svg>
                        </span>
                        <div class="min-w-0">
                            <p class="text-2xl font-extrabold text-gray-900">{{ $k['total'] }}</p>
                            <p class="text-sm text-gray-600">Arsip {{ $k['nama'] }}</p>
                            <p class="mt-1 whitespace-nowrap text-xs text-emerald-700 sm:mt-0">+{{ $k['bulanIni'] }} bulan ini</p>
                        </div>
                    </div>
                @endforeach
            </div>
            </section>

            <div class="grid items-start gap-6 lg:grid-cols-5">
                {{-- Petugas --}}
                <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-emerald-900/5 lg:col-span-3">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-gray-100 px-6 py-4">
                        <h3 class="font-bold text-[#0F3D2E]">Petugas {{ $admin ? 'semua KUA' : 'KUA' }}</h3>
                        <p class="text-xs text-gray-500">
                            {{ $aktif->count() }} aktif &middot; {{ $petugas->count() - $aktif->count() }} nonaktif
                            @if ($belumBertugas)
                                &middot; <span class="font-semibold text-amber-700">{{ $belumBertugas }} belum ada bidang</span>
                            @endif
                        </p>
                    </div>
                    {{-- Ringkasan petugas aktif per bidang --}}
                    <p class="flex flex-wrap gap-x-5 gap-y-1 border-b border-gray-100 px-6 py-3 text-sm text-gray-600">
                        <span class="font-semibold text-gray-700">Petugas aktif per bidang:</span>
                        @foreach ($kategori as $k)
                            @php $jumlah = $aktif->where('bidang', $k['slug'])->count(); @endphp
                            <span class="whitespace-nowrap {{ $jumlah ? '' : 'text-amber-700' }}">
                                {{ $k['nama'] }} <strong class="{{ $jumlah ? 'text-gray-900' : '' }}">{{ $jumlah }}</strong>
                            </span>
                        @endforeach
                    </p>
                    <div class="max-h-96 overflow-auto">
                        <table class="min-w-full whitespace-nowrap text-sm">
                            <thead class="bg-gray-50 text-left text-gray-600">
                                <tr>
                                    <th class="px-6 py-3">Nama</th>
                                    <th class="px-4 py-3">Status</th>
                                    <th class="px-4 py-3">Bidang</th>
                                    <th class="px-4 py-3 text-center">Input bulan ini</th>
                                    <th class="px-4 py-3">Login terakhir</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse ($petugas as $p)
                                    <tr class="{{ $p->is_active ? '' : 'bg-gray-50 text-gray-400' }}">
                                        <td class="px-6 py-3">
                                            <p class="font-semibold {{ $p->is_active ? 'text-gray-900' : 'text-gray-500' }}">{{ $p->name }}</p>
                                            @if ($admin)
                                                <p class="text-xs text-gray-500">{{ $p->kua->nama ?? '-' }}</p>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="inline-flex items-center gap-1.5 font-medium {{ $p->is_active ? 'text-emerald-700' : 'text-red-700' }}">
                                                <span class="h-2 w-2 rounded-full {{ $p->is_active ? 'bg-emerald-500' : 'bg-red-500' }}" aria-hidden="true"></span>
                                                {{ $p->is_active ? 'Aktif' : 'Nonaktif' }}
                                            </span>
                                            @unless ($p->is_active)
                                                <p class="text-xs text-gray-500">Tidak bisa login</p>
                                            @endunless
                                        </td>
                                        <td class="px-4 py-3">
                                            {{ \App\Support\Kategori::ada($p->bidang) ? \App\Support\Kategori::nama($p->bidang) : 'Belum ada' }}
                                        </td>
                                        <td class="px-4 py-3 text-center">{{ $inputPetugas[$p->id] ?? 0 }}</td>
                                        <td class="px-4 py-3 {{ $p->is_active ? 'text-gray-500' : '' }}">{{ $p->terakhir_login?->format('d/m/Y H:i') ?? 'Belum pernah' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-10 text-center text-gray-500">Belum ada petugas.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Arsip terbaru --}}
                <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-emerald-900/5 lg:col-span-2">
                    <div class="border-b border-gray-100 px-6 py-4">
                        <h3 class="font-bold text-[#0F3D2E]">Arsip terbaru</h3>
                    </div>
                    @forelse ($terbaru as $a)
                        <a href="{{ route('arsip.show', ['kategori' => \App\Support\Kategori::slugDariKode($a->jenisArsip->kode), 'arsip' => $a->id]) }}"
                           class="block border-b border-gray-50 px-6 py-3.5 transition last:border-0 hover:bg-emerald-50/50">
                            <p class="truncate font-semibold text-gray-900">{{ $a->judul }}</p>
                            <p class="text-sm text-gray-500">{{ $a->jenisArsip->nama }} &middot; {{ $a->created_at->format('d/m/Y') }}</p>
                        </a>
                    @empty
                        <p class="px-6 py-10 text-center text-sm text-gray-500">Belum ada arsip.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
