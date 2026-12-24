@php
    $saya = auth()->user();

    // Judul kolom tabel arsip terbaru mengikuti bidang petugas
    [$kolomNama, $kolomInfo] = match ($bidang) {
        'nikah' => ['Nama catin', 'Tanggal akad'],
        'wakaf' => ['Nama wakif', 'Tanggal ikrar'],
        'masjid' => ['Nama masjid/musala', 'Desa'],
        'majelis' => ['Nama majelis taklim', 'Pengasuh'],
    };
    $terbaru->loadMissing(['pernikahan', 'wakaf.pihak', 'masjid', 'majelisTaklim']);
@endphp
<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-[#0F3D2E] leading-tight">Dashboard {{ $namaBidang }}</h2>
    </x-slot>

    <div class="py-4 sm:py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4 sm:space-y-6">

            @if (session('status'))
                <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-green-800">{{ session('status') }}</div>
            @endif

            {{-- Sambutan dan tombol utama --}}
            <div class="bg-[#0F3D2E] garis-register rounded-2xl p-5 text-white shadow-lg sm:p-8">
                <p class="text-xs text-emerald-200 sm:text-sm">{{ now()->translatedFormat('l, j F Y') }}</p>
                <div class="mt-1 flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h1 class="text-xl font-extrabold sm:text-3xl">Selamat datang, {{ $saya->name }}</h1>
                        <p class="mt-1 text-xs text-emerald-100 sm:mt-2 sm:text-sm">{{ $saya->labelPeran() }} &middot; {{ $saya->kua->nama ?? '-' }}</p>
                    </div>
                    <a href="{{ route('arsip.create', $bidang) }}"
                       class="inline-flex shrink-0 items-center justify-center rounded-xl bg-amber-400 px-6 py-2.5 sm:py-3 text-sm font-bold text-[#0F3D2E] transition hover:bg-amber-300">
                        + Tambah arsip {{ $namaBidang }}
                    </a>
                </div>
            </div>

            {{-- Ringkasan: di HP menjadi satu kartu bersekat, di layar lebar tiga kartu --}}
            <div class="grid grid-cols-3 divide-x divide-gray-100 rounded-2xl bg-white shadow-sm ring-1 ring-emerald-900/5 sm:gap-4 sm:divide-x-0 sm:rounded-none sm:bg-transparent sm:shadow-none sm:ring-0">
                @foreach ([['Total', ' arsip', $total], ['Bulan ini', '', $bulanIni], ['Hari ini', '', $hariIni]] as [$label, $lanjutan, $angka])
                    <div class="px-2 py-4 text-center sm:rounded-2xl sm:bg-white sm:p-5 sm:text-left sm:shadow-sm sm:ring-1 sm:ring-emerald-900/5">
                        <p class="text-2xl font-extrabold text-gray-900 sm:text-3xl">{{ $angka }}</p>
                        <p class="text-xs text-gray-600 sm:text-sm">{{ $label }}<span class="hidden sm:inline">{{ $lanjutan }}</span></p>
                    </div>
                @endforeach
            </div>

            {{-- Arsip terbaru --}}
            <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-emerald-900/5">
                <div class="flex items-center justify-between gap-3 border-b border-gray-100 px-4 py-3 sm:px-6 sm:py-4">
                    <h3 class="font-bold text-[#0F3D2E]">Arsip<span class="hidden sm:inline"> {{ $namaBidang }}</span> terbaru</h3>
                    <a href="{{ route('arsip.index') }}" class="shrink-0 whitespace-nowrap text-sm font-semibold text-emerald-700 hover:text-emerald-900">Lihat semua &rarr;</a>
                </div>
                {{-- Di layar sempit tabel bisa digeser ke samping --}}
                <div class="overflow-x-auto">
                <table class="min-w-full whitespace-nowrap text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3 sm:px-6">{{ $kolomNama }}</th>
                            <th class="px-4 py-3">{{ $kolomInfo }}</th>
                            <th class="px-4 py-3 sm:px-6">Lokasi penyimpanan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($terbaru as $a)
                            @php
                                [$nama, $info] = match ($bidang) {
                                    'nikah' => [$a->judul, $a->pernikahan?->tgl_akad?->format('d/m/Y')],
                                    'wakaf' => [
                                        $a->wakaf?->pihak->firstWhere('peran', 'wakif')?->nama,
                                        $a->wakaf?->tgl_ikrar?->format('d/m/Y'),
                                    ],
                                    'masjid' => [$a->masjid?->nama, $a->masjid?->desa],
                                    'majelis' => [$a->majelisTaklim?->nama, $a->majelisTaklim?->pengasuh],
                                };
                            @endphp
                            <tr class="hover:bg-emerald-50/50">
                                <td class="px-4 py-3 sm:px-6 sm:py-3.5">
                                    <a href="{{ route('arsip.show', ['kategori' => $bidang, 'arsip' => $a->id]) }}"
                                       class="font-semibold text-gray-900 underline decoration-emerald-600/40 underline-offset-4 hover:text-emerald-800">
                                        {{ $nama ?: $a->judul }}
                                    </a>
                                </td>
                                <td class="px-4 py-3 text-gray-700 sm:py-3.5">{{ $info ?: '-' }}</td>
                                <td class="px-4 py-3 text-gray-700 sm:px-6 sm:py-3.5">{{ $a->lokasi_penyimpanan }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-10 text-center text-gray-500">Belum ada arsip {{ $namaBidang }}.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
