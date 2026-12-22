@php
    $saya = auth()->user();
    $bolehUbah = $saya->bisaMengelolaArsip() && $saya->kua_id === $arsip->kua_id;
    $fmt = fn($t) => $t ? $t->format('d/m/Y') : null;
@endphp
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $arsip->jenisArsip->nama }}: {{ $arsip->judul }}
            </h2>
            <div class="flex gap-3" x-data="{ konfirmasiHapus: false }">
                <a href="{{ route('arsip.index') }}" class="text-sm text-gray-600 underline self-center">Kembali</a>
                @if ($bolehUbah)
                    <a href="{{ route('arsip.edit', ['kategori' => $kategori, 'arsip' => $arsip->id]) }}"
                        class="inline-flex items-center px-4 py-2 bg-gray-800 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                        Ubah
                    </a>
                    <button type="button" @click="konfirmasiHapus = true"
                        class="inline-flex items-center px-4 py-2 bg-red-600 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700">
                        Hapus
                    </button>

                    {{-- Dialog konfirmasi hapus permanen --}}
                    <div x-show="konfirmasiHapus" x-cloak x-transition.opacity
                        @keydown.escape.window="konfirmasiHapus = false"
                        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
                        <div @click.outside="konfirmasiHapus = false"
                            class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl">
                            <h3 class="text-lg font-semibold text-gray-900">Hapus arsip ini?</h3>
                            <p class="mt-2 text-sm text-gray-600">
                                Arsip <strong>{{ $arsip->nomor_arsip }}</strong> ({{ $arsip->judul }})
                                beserta seluruh datanya akan dihapus <strong>permanen</strong>
                                dan tidak bisa dipulihkan.
                            </p>
                            <form method="POST"
                                action="{{ route('arsip.destroy', ['kategori' => $kategori, 'arsip' => $arsip->id]) }}"
                                class="mt-6 flex justify-end gap-3">
                                @csrf
                                @method('DELETE')
                                <button type="button" @click="konfirmasiHapus = false"
                                    class="px-4 py-2 text-sm text-gray-600 rounded-md hover:bg-gray-100">
                                    Batal
                                </button>
                                <button type="submit"
                                    class="inline-flex items-center px-4 py-2 bg-red-600 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700">
                                    Ya, hapus permanen
                                </button>
                            </form>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="p-4 bg-green-100 text-green-800 rounded">{{ session('status') }}</div>
            @endif

            {{-- Lokasi disorot karena inilah fungsi utama sistem --}}
            <div class="bg-indigo-50 border border-indigo-200 sm:rounded-lg p-6">
                <p class="text-xs uppercase tracking-widest text-indigo-700">Lokasi penyimpanan</p>
                <p class="mt-1 text-2xl font-bold text-indigo-900">{{ $arsip->lokasi_penyimpanan }}</p>
                @if ($arsip->catatan_lokasi)
                    <p class="mt-1 text-sm text-indigo-800">{{ $arsip->catatan_lokasi }}</p>
                @endif
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold text-gray-900 mb-2">Informasi arsip</h3>
                <dl class="divide-y divide-gray-100">
                    <x-baris label="Nomor arsip" :nilai="$arsip->nomor_arsip" />
                    <x-baris label="Kategori" :nilai="$arsip->jenisArsip->nama" />
                    <x-baris label="Tampil di pencarian publik" :nilai="$arsip->tampil_publik ? 'Ya' : 'Tidak'" />
                    <x-baris label="KUA" :nilai="$arsip->kua->nama ?? null" />
                    <x-baris label="Diinput oleh" :nilai="($arsip->pembuat->name ?? '-') . ' pada ' . $arsip->created_at->format('d/m/Y H:i')" />
                    <x-baris label="Terakhir diubah" :nilai="($arsip->pengubah->name ?? '-') . ' pada ' . $arsip->updated_at->format('d/m/Y H:i')" />
                </dl>
            </div>

            @if ($kategori === 'nikah')
                @php $p = $arsip->pernikahan; @endphp
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="font-semibold text-gray-900 mb-2">Akad nikah</h3>
                    <dl class="divide-y divide-gray-100">
                        <x-baris label="Tanggal akad" :nilai="$fmt($p?->tgl_akad)" />
                        <x-baris label="Tempat nikah" :nilai="$p?->tempat_akad" />
                        <x-baris label="Nomor akta" :nilai="$p?->no_akta" />
                        <x-baris label="Tanggal pencatatan" :nilai="$fmt($p?->tgl_pencatatan)" />
                        <x-baris label="Penghulu" :nilai="$p?->nama_penghulu" />
                    </dl>
                </div>

                @foreach (['suami' => 'Calon suami', 'istri' => 'Calon istri'] as $peran => $judulBagian)
                    @php $c = $p?->calonPengantin->firstWhere('peran', $peran); @endphp
                    <div class="bg-white shadow-sm sm:rounded-lg p-6">
                        <h3 class="font-semibold text-gray-900 mb-2">{{ $judulBagian }}</h3>
                        <dl class="divide-y divide-gray-100">
                            <x-baris label="Nama" :nilai="$c?->nama" />
                            <x-baris label="NIK" :nilai="$c?->nik" />
                            <x-baris label="Tempat, tanggal lahir" :nilai="trim(($c?->tempat_lahir ?? '') . ', ' . ($fmt($c?->tgl_lahir) ?? ''), ', ')" />
                            <x-baris label="Pendidikan" :nilai="$c?->pendidikan" />
                            <x-baris label="Alamat" :nilai="trim(($c?->alamat ?? '') . ' ' . ($c?->desa ? '(' . $c->desa . ')' : ''))" />
                            <x-baris label="Nomor seri buku nikah" :nilai="$c?->no_seri_buku" />
                        </dl>
                    </div>
                @endforeach

                @php $wali = $p?->wali->first(); @endphp
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="font-semibold text-gray-900 mb-2">Wali nikah</h3>
                    <dl class="divide-y divide-gray-100">
                        <x-baris label="Nama" :nilai="$wali?->nama" />
                        <x-baris label="Hubungan" :nilai="$wali?->hubungan" />
                        <x-baris label="Jenis wali" :nilai="$wali ? ($wali->jenis_wali === 'hakim' ? 'Wali hakim' : 'Wali nasab') : null" />
                    </dl>
                </div>
            @endif

            @if ($kategori === 'wakaf')
                @php $k = $arsip->wakaf; @endphp
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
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
                    <div class="bg-white shadow-sm sm:rounded-lg p-6">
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
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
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
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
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
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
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
