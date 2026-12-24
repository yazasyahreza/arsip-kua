@php
    $fmt = fn($t) => $t ? $t->format('d/m/Y') : null;
@endphp
<x-app-layout>
        <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="min-w-0 font-semibold text-xl text-gray-800 leading-tight">
                {{ $arsip->jenisArsip->nama }}: {{ $arsip->judul }}
            </h2>
            <a href="{{ route('arsip.index', ['kategori' => $kategori]) }}" aria-label="Kembali"
               class="inline-flex shrink-0 items-center gap-2 rounded-lg border border-gray-300 bg-white p-2 text-sm font-medium text-gray-700 shadow-sm transition hover:border-emerald-600 hover:bg-emerald-50 hover:text-emerald-800 sm:px-4">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                <span class="hidden sm:inline">Kembali</span>
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="p-4 bg-green-100 text-green-800 rounded">{{ session('status') }}</div>
            @endif

            {{-- Lokasi disorot karena inilah fungsi utama sistem --}}
            <div class="bg-indigo-50 border border-indigo-200 rounded-lg p-6">
                <p class="text-xs uppercase tracking-widest text-indigo-700">Lokasi penyimpanan</p>
                <p class="mt-1 text-2xl font-bold text-indigo-900">{{ $arsip->lokasi_penyimpanan }}</p>
                @if ($arsip->catatan_lokasi)
                    <p class="mt-1 text-sm text-indigo-800">{{ $arsip->catatan_lokasi }}</p>
                @endif
            </div>

            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="font-semibold text-gray-900 mb-2">Informasi arsip</h3>
                <dl class="divide-y divide-gray-100">
                    <x-baris label="Nomor arsip" :nilai="$arsip->nomor_arsip" />
                    <x-baris label="Kategori" :nilai="$arsip->jenisArsip->nama" />
                    @if ($kategori !== 'nikah')
                        <x-baris label="Tampil di pencarian publik" :nilai="$arsip->tampil_publik ? 'Ya' : 'Tidak'" />
                    @endif
                    <x-baris label="KUA" :nilai="$arsip->kua->nama ?? null" />
                    <x-baris label="Diinput oleh" :nilai="($arsip->pembuat->name ?? '-') . ' pada ' . $arsip->created_at->format('d/m/Y H:i')" />
                    <x-baris label="Terakhir diubah" :nilai="($arsip->pengubah->name ?? '-') . ' pada ' . $arsip->updated_at->format('d/m/Y H:i')" />
                </dl>
            </div>

            @if ($kategori === 'nikah')
                @php $p = $arsip->pernikahan; @endphp
                <div class="bg-white shadow-sm rounded-lg p-6">
                    <h3 class="font-semibold text-gray-900 mb-2">Data nikah</h3>
                    <dl class="divide-y divide-gray-100">
                        <x-baris label="Tanggal akad" :nilai="$fmt($p?->tgl_akad)" />
                        <x-baris label="Tempat nikah" :nilai="match ($p?->tempat_akad) { 'KT' => 'KT (di kantor)', 'BD' => 'BD (di luar kantor)', default => null }" />
                        <x-baris label="Nama calon suami" :nilai="$p?->calonPengantin->firstWhere('peran', 'suami')?->nama" />
                        <x-baris label="Nama calon istri" :nilai="$p?->calonPengantin->firstWhere('peran', 'istri')?->nama" />
                        <x-baris label="Nama wali" :nilai="$p?->wali->first()?->nama" />
                    </dl>
                </div>
            @endif

            @if ($kategori === 'wakaf')
                @php $k = $arsip->wakaf; @endphp
                <div class="bg-white shadow-sm rounded-lg p-6">
                    <h3 class="font-semibold text-gray-900 mb-2">Data wakaf</h3>
                    <dl class="divide-y divide-gray-100">
                        <x-baris label="Nomor AIW" :nilai="$k?->no_aiw" />
                        <x-baris label="Tanggal ikrar" :nilai="$fmt($k?->tgl_ikrar)" />
                        <x-baris label="Jenis harta" :nilai="$k?->jenis_harta" />
                        <x-baris label="Luas" :nilai="$k?->luas_m2 !== null ? $k->luas_m2 . ' m2' : null" />
                        <x-baris label="Peruntukan" :nilai="$k?->peruntukan" />
                        <x-baris label="Alamat objek" :nilai="trim(($k?->alamat_objek ?? '') . ' ' . ($k?->desa ? '(' . $k->desa . ')' : ''))" />
                        <x-baris label="Nomor sertifikat" :nilai="$k?->no_sertifikat" />
                    </dl>
                </div>
                @foreach (['wakif' => 'Wakif', 'nazhir' => 'Nazhir'] as $peran => $judulBagian)
                    @php $b = $k?->pihak->firstWhere('peran', $peran); @endphp
                    <div class="bg-white shadow-sm rounded-lg p-6">
                        <h3 class="font-semibold text-gray-900 mb-2">{{ $judulBagian }}</h3>
                        <dl class="divide-y divide-gray-100">
                            <x-baris label="Nama" :nilai="$b?->nama" />
                            <x-baris label="Jenis" :nilai="$b ? ucfirst($b->jenis) : null" />
                            <x-baris label="Alamat" :nilai="$b?->alamat" />
                        </dl>
                    </div>
                @endforeach
            @endif

            @if ($kategori === 'masjid')
                @php $m = $arsip->masjid; @endphp
                <div class="bg-white shadow-sm rounded-lg p-6">
                    <h3 class="font-semibold text-gray-900 mb-2">Data masjid atau musala</h3>
                    <dl class="divide-y divide-gray-100">
                        <x-baris label="Nama" :nilai="$m?->nama" />
                        <x-baris label="Jenis" :nilai="$m ? ucfirst($m->jenis) : null" />
                        <x-baris label="Alamat" :nilai="trim(($m?->alamat ?? '') . ' ' . ($m?->desa ? '(' . $m->desa . ')' : ''))" />
                        <x-baris label="Tahun berdiri" :nilai="$m?->tahun_berdiri" />
                        <x-baris label="Daya tampung" :nilai="$m?->daya_tampung" />
                        <x-baris label="Status tanah" :nilai="$m ? str_replace('_', ' ', (string) $m->status_tanah) : null" />
                    </dl>
                </div>
            @endif

            @if ($kategori === 'majelis')
                @php $j = $arsip->majelisTaklim; @endphp
                <div class="bg-white shadow-sm rounded-lg p-6">
                    <h3 class="font-semibold text-gray-900 mb-2">Data majelis taklim</h3>
                    <dl class="divide-y divide-gray-100">
                        <x-baris label="Nama" :nilai="$j?->nama" />
                        <x-baris label="Pengasuh" :nilai="$j?->pengasuh" />
                        <x-baris label="Alamat" :nilai="trim(($j?->alamat ?? '') . ' ' . ($j?->desa ? '(' . $j->desa . ')' : ''))" />
                        <x-baris label="Tahun berdiri" :nilai="$j?->tahun_berdiri" />
                        <x-baris label="Jumlah jamaah" :nilai="$j?->jumlah_jamaah" />
                        <x-baris label="Jadwal kegiatan" :nilai="$j?->jadwal_kegiatan" />
                    </dl>
                </div>
            @endif

            @if (in_array($kategori, ['masjid', 'majelis'], true))
                <div class="bg-white shadow-sm rounded-lg p-6">
                    <h3 class="font-semibold text-gray-900 mb-2">Pengurus</h3>
                    @forelse ($arsip->pengurus as $u)
                        <div class="py-2 text-sm text-gray-900 border-b border-gray-100 last:border-0">
                            <span class="font-medium">{{ $u->nama }}</span>
                            <span class="text-gray-500"> &middot; {{ $u->jabatan ?: '-' }}</span>
                            @if ($u->no_hp)
                                <span class="text-gray-500"> &middot; {{ $u->no_hp }}</span>
                            @endif
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">Belum ada data pengurus.</p>
                    @endforelse
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
