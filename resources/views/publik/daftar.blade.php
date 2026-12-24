@php
    $placeholderCari = [
        'masjid' => 'Cari nama masjid, desa, atau alamat',
        'majelis' => 'Cari nama majelis, pengasuh, atau desa',
        'wakaf' => 'Cari peruntukan, jenis harta, nazhir, atau desa',
    ][$jenis];
@endphp
<x-publik-layout :judul="$judul">

    <section class="border-b border-[#0F3D2E]/15">
        <div class="max-w-6xl mx-auto px-4 py-10 lg:py-12">
            <p class="flex items-center gap-3 text-xs font-bold uppercase tracking-[0.2em] text-[#8A6D1F]">
                <span class="h-px w-8 bg-[#8A6D1F]"></span> Data lembaga
            </p>
            <h1 class="font-judul mt-3 text-3xl font-bold text-[#0F3D2E] sm:text-4xl">{{ $judul }}</h1>
            <p class="mt-2 text-gray-700">Data yang tercatat di arsip KUA. Hanya untuk dilihat.</p>
        </div>
    </section>

    <div class="max-w-6xl mx-auto px-4 py-10">
        <div
            class="overflow-hidden rounded-md border border-[#0F3D2E]/25 bg-white shadow-[5px_5px_0_0_rgba(15,61,46,0.1)]">

            <form method="GET" action="{{ route('publik.daftar', $jenis) }}"
                class="flex flex-col gap-3 border-b border-[#0F3D2E]/15 p-4 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-sm text-gray-600">
                    <span class="font-judul text-lg font-bold text-[#0F3D2E]">{{ $data->total() }}</span> data tercatat
                </p>
                <div class="flex gap-2">
                    <input type="text" name="q" value="{{ $cari }}"
                        placeholder="{{ $placeholderCari }}"
                        class="w-full sm:w-72 rounded-md border-gray-300 shadow-sm text-sm focus:border-[#1B6B4A] focus:ring-[#1B6B4A]">
                    <button
                        class="rounded-md bg-[#0F3D2E] px-5 py-2 text-sm font-semibold text-white hover:bg-[#1B6B4A]">Cari</button>
                </div>
            </form>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead
                        class="border-b-2 border-[#0F3D2E]/70 text-left text-[11px] uppercase tracking-widest text-[#0F3D2E]">
                        <tr>
                            @if ($jenis === 'masjid')
                                <th class="px-4 py-3">Nama</th>
                                <th class="px-4 py-3">Jenis</th>
                                <th class="px-4 py-3">Alamat</th>
                                <th class="px-4 py-3">Tahun berdiri</th>
                            @elseif ($jenis === 'majelis')
                                <th class="px-4 py-3">Nama</th>
                                <th class="px-4 py-3">Pengasuh</th>
                                <th class="px-4 py-3">Alamat</th>
                                <th class="px-4 py-3">Tahun berdiri</th>
                            @else
                                <th class="px-4 py-3">Peruntukan</th>
                                <th class="px-4 py-3">Jenis harta</th>
                                <th class="px-4 py-3">Nama Nazhir</th>
                                <th class="px-4 py-3">Desa</th>
                                <th class="px-4 py-3">Tahun ikrar</th>
                            @endif
                            <th class="px-4 py-3">KUA</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#0F3D2E]/10">
                        @forelse ($data as $d)
                            <tr class="transition hover:bg-amber-50">
                                @if ($jenis === 'masjid')
                                    <td class="px-4 py-3.5 font-semibold text-gray-900">{{ $d->nama }}</td>
                                    <td class="px-4 py-3.5 text-gray-600">{{ ucfirst($d->jenis) }}</td>
                                    <td class="px-4 py-3.5 text-gray-600">
                                        {{ trim(($d->alamat ?? '') . ' ' . ($d->desa ? '(' . $d->desa . ')' : '')) ?: '-' }}
                                    </td>
                                    <td class="px-4 py-3.5 text-gray-600">{{ $d->tahun_berdiri ?? '-' }}</td>
                                @elseif ($jenis === 'majelis')
                                    <td class="px-4 py-3.5 font-semibold text-gray-900">{{ $d->nama }}</td>
                                    <td class="px-4 py-3.5 text-gray-600">{{ $d->pengasuh ?? '-' }}</td>
                                    <td class="px-4 py-3.5 text-gray-600">
                                        {{ trim(($d->alamat ?? '') . ' ' . ($d->desa ? '(' . $d->desa . ')' : '')) ?: '-' }}
                                    </td>
                                    <td class="px-4 py-3.5 text-gray-600">{{ $d->tahun_berdiri ?? '-' }}</td>
                                @else
                                    <td class="px-4 py-3.5 font-semibold text-gray-900">{{ $d->peruntukan ?? '-' }}
                                    </td>
                                    <td class="px-4 py-3.5 text-gray-600">{{ $d->jenis_harta ?? '-' }}</td>
                                    <td class="px-4 py-3.5 text-gray-600">
                                        {{ $d->pihak->firstWhere('peran', 'nazhir')?->nama ?? '-' }}</td>
                                    <td class="px-4 py-3.5 text-gray-600">{{ $d->desa ?? '-' }}</td>
                                    <td class="px-4 py-3.5 text-gray-600">
                                        {{ $d->tgl_ikrar ? $d->tgl_ikrar->format('Y') : '-' }}</td>
                                @endif
                                <td class="px-4 py-3.5 text-gray-600">{{ $d->arsip->kua->nama ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $jenis === 'wakaf' ? 6 : 5 }}"
                                    class="px-4 py-12 text-center text-gray-500">Belum ada data yang
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-6">{{ $data->links() }}</div>
    </div>
</x-publik-layout>
