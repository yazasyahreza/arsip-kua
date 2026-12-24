@php
    $petugas = auth()->user()->isPetugas();
    $judulHalaman = 'Data Arsip';

    // Kolom tabel mengikuti bidang petugas, atau kategori yang sedang disaring
    $jenisTabel = $petugas ? auth()->user()->bidang : $slug;
    if (\App\Support\Kategori::ada($jenisTabel)) {
        $judulHalaman .= ' ' . \App\Support\Kategori::nama($jenisTabel);
    }
    $kolom = match ($jenisTabel) {
        'nikah' => ['Nama catin', 'Tanggal akad'],
        'wakaf' => ['Nama wakif', 'Nazhir', 'Tanggal ikrar'],
        'masjid' => ['Nama masjid/musala', 'Jenis', 'Desa'],
        'majelis' => ['Nama majelis taklim', 'Pengasuh', 'Desa'],
        default => ['Nama arsip'],
    };
    $petunjukCari = match ($jenisTabel) {
        'nikah' => 'Cari nama catin, nama wali, nomor arsip, lokasi...',
        'wakaf' => 'Cari nama wakif, nazhir, nomor AIW, desa, lokasi...',
        'masjid' => 'Cari nama masjid/musala, desa, nomor arsip, lokasi...',
        'majelis' => 'Cari nama majelis, pengasuh, desa, lokasi...',
        default => 'Cari nama, nomor arsip, lokasi...',
    };
    $tampilKategori = !$petugas && !$jenisTabel;
    $jumlahKolom = count($kolom) + 3 + (int) $tampilKategori + (int) auth()->user()->isAdminKabupaten();
@endphp
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h2 class="min-w-0 font-semibold text-xl text-gray-800 leading-tight">{{ $judulHalaman }}</h2>
            @if (auth()->user()->bisaMengelolaArsip())
                <a href="{{ route('arsip.pilih') }}" aria-label="Tambah arsip"
                    class="inline-flex shrink-0 items-center gap-1.5 whitespace-nowrap rounded-lg bg-[#0F3D2E] px-3 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-900 sm:px-4">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor"
                        aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    <span>Tambah<span class="hidden sm:inline"> arsip</span></span>
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-12" x-data="{ urlHapus: '', namaHapus: '' }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="p-4 bg-green-100 text-green-800 rounded">{{ session('status') }}</div>
            @endif

            <form method="GET" action="{{ route('arsip.index') }}" class="flex gap-2">
                <input type="text" name="q" value="{{ $cari }}" placeholder="{{ $petunjukCari }}"
                    class="min-w-0 flex-1 sm:w-96 sm:flex-none rounded-md border-gray-300 shadow-sm text-sm">
                @unless ($petugas)
                    <input type="hidden" name="kategori" value="{{ $slug }}">
                @endunless
                <button
                    class="px-4 py-2 bg-white border border-gray-300 rounded-md text-sm hover:bg-gray-50">Cari</button>
            </form>

            <div class="bg-white shadow-sm rounded-lg overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Nomor</th>
                            @if ($tampilKategori)
                                <th class="px-4 py-3">Kategori</th>
                            @endif
                            @foreach ($kolom as $judulKolom)
                                <th class="px-4 py-3">{{ $judulKolom }}</th>
                            @endforeach
                            <th class="px-4 py-3">Lokasi penyimpanan</th>
                            @if (auth()->user()->isAdminKabupaten())
                                <th class="px-4 py-3">KUA</th>
                            @endif
                            <th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($arsip as $a)
                            @php
                                $s = \App\Support\Kategori::slugDariKode($a->jenisArsip->kode);
                                $bolehUbah =
                                    auth()->user()->bisaMengelolaArsip() && auth()->user()->kua_id === $a->kua_id;
                                $isi = match ($jenisTabel) {
                                    'nikah' => [$a->judul, $a->pernikahan?->tgl_akad?->format('d/m/Y')],
                                    'wakaf' => [
                                        $a->wakaf?->pihak->firstWhere('peran', 'wakif')?->nama,
                                        $a->wakaf?->pihak->firstWhere('peran', 'nazhir')?->nama,
                                        $a->wakaf?->tgl_ikrar?->format('d/m/Y'),
                                    ],
                                    'masjid' => [
                                        $a->masjid?->nama,
                                        ucfirst((string) $a->masjid?->jenis),
                                        $a->masjid?->desa,
                                    ],
                                    'majelis' => [
                                        $a->majelisTaklim?->nama,
                                        $a->majelisTaklim?->pengasuh,
                                        $a->majelisTaklim?->desa,
                                    ],
                                    default => [$a->judul],
                                };
                            @endphp
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-mono text-xs">{{ $a->nomor_arsip }}</td>
                                @if ($tampilKategori)
                                    <td class="px-4 py-3">{{ $a->jenisArsip->nama }}</td>
                                @endif
                                @foreach ($isi as $nilai)
                                    <td class="px-4 py-3 {{ $loop->first ? 'font-medium text-gray-900' : '' }}">
                                        {{ filled($nilai) ? $nilai : '-' }}</td>
                                @endforeach
                                <td class="px-4 py-3">{{ $a->lokasi_penyimpanan }}</td>
                                @if (auth()->user()->isAdminKabupaten())
                                    <td class="px-4 py-3">{{ $a->kua->nama ?? '-' }}</td>
                                @endif
                                <td class="px-4 py-3">
                                    <div class="flex gap-1">
                                        <a href="{{ route('arsip.show', ['kategori' => $s, 'arsip' => $a->id]) }}"
                                            title="Lihat" aria-label="Lihat {{ $a->nomor_arsip }}"
                                            class="rounded-md p-2 text-emerald-700 hover:bg-emerald-50">
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6"
                                                stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M2.04 12.32a1.01 1.01 0 0 1 0-.64C3.42 7.51 7.36 4.5 12 4.5c4.64 0 8.57 3.01 9.96 7.18.07.21.07.43 0 .64C20.58 16.49 16.64 19.5 12 19.5c-4.64 0-8.57-3.01-9.96-7.18Z" />
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                            </svg>
                                        </a>
                                        @if ($bolehUbah)
                                            <a href="{{ route('arsip.edit', ['kategori' => $s, 'arsip' => $a->id]) }}"
                                                title="Ubah" aria-label="Ubah {{ $a->nomor_arsip }}"
                                                class="rounded-md p-2 text-amber-600 hover:bg-amber-50">
                                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                                    stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="m16.86 4.49 1.69-1.69a1.88 1.88 0 1 1 2.65 2.65L10.58 16.07a4.5 4.5 0 0 1-1.9 1.13L6 18l.8-2.69a4.5 4.5 0 0 1 1.13-1.9l8.93-8.92ZM18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                                </svg>
                                            </a>
                                            <button type="button" title="Hapus"
                                                aria-label="Hapus {{ $a->nomor_arsip }}"
                                                data-url="{{ route('arsip.destroy', ['kategori' => $s, 'arsip' => $a->id]) }}"
                                                data-nama="{{ $a->nomor_arsip }} ({{ $a->judul }})"
                                                @click="urlHapus = $el.dataset.url; namaHapus = $el.dataset.nama"
                                                class="rounded-md p-2 text-red-600 hover:bg-red-50">
                                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                                    stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M4 7h16M10 11v6m4-6v6M6 7l1 12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-12M9 7V4h6v3" />
                                                </svg>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $jumlahKolom }}" class="px-4 py-8 text-center text-gray-500">Belum ada
                                    arsip yang cocok.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $arsip->links() }}
        </div>

        {{-- Dialog konfirmasi hapus permanen --}}
        <div x-show="urlHapus" x-cloak x-transition.opacity @keydown.escape.window="urlHapus = ''"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
            <div @click.outside="urlHapus = ''" class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl">
                <h3 class="text-lg font-semibold text-gray-900">Hapus arsip ini?</h3>
                <p class="mt-2 text-sm text-gray-600">
                    Arsip <strong x-text="namaHapus"></strong> beserta seluruh datanya akan dihapus
                    <strong>permanen</strong> dan tidak bisa dipulihkan.
                </p>
                <form method="POST" :action="urlHapus" class="mt-6 flex justify-end gap-3">
                    @csrf
                    @method('DELETE')
                    <button type="button" @click="urlHapus = ''"
                        class="px-4 py-2 text-sm text-gray-600 rounded-md hover:bg-gray-100">Batal</button>
                    <button type="submit"
                        class="px-4 py-2 bg-red-600 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700">
                        Ya, hapus permanen
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
