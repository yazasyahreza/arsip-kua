@php
    $keterangan = [
        'masjid' => 'Masjid dan musala yang tercatat di arsip KUA.',
        'majelis' => 'Majelis taklim beserta pengasuhnya yang tercatat di arsip KUA.',
        'wakaf' => 'Harta wakaf beserta peruntukannya yang tercatat di arsip KUA.',
    ][$jenis];
@endphp
<x-publik-layout :judul="$judul">

    <section class="relative isolate overflow-hidden bg-[#0F3D2E] text-white">
        <x-pola-islami />
        <div class="mx-auto grid max-w-6xl gap-10 px-5 py-12 sm:px-8 sm:py-16 lg:grid-cols-12 lg:items-center">
            <div class="min-w-0 lg:col-span-7">
                <h1 class="font-display break-words text-[clamp(2.5rem,11vw,5rem)] leading-[0.95]">{{ $judul }}</h1>
                <p class="mt-6 max-w-md text-lg leading-relaxed text-emerald-100">{{ $keterangan }}</p>
                <p class="mt-8 flex items-baseline gap-3 border-t border-white/25 pt-5">
                    <span class="font-display text-6xl leading-none tabular-nums text-amber-400">{{ $data->total() }}</span>
                    <span class="text-sm font-bold">{{ $cari !== '' ? 'data cocok dengan pencarian' : 'data tercatat' }}</span>
                </p>
            </div>
            <div class="min-w-0 lg:col-span-5">
                <x-mihrab-ayat :jenis="$jenis" />
            </div>
        </div>
    </section>

    <div class="mx-auto max-w-6xl px-5 pb-16 pt-8 sm:px-8 sm:pb-24 sm:pt-12">
        <form method="GET" action="{{ route('publik.daftar', $jenis) }}" class="flex items-stretch gap-4 border-b-2 border-[#0F3D2E] focus-within:border-amber-500">
            <label for="q" class="sr-only">Kata kunci</label>
            <input id="q" type="search" name="q" value="{{ $cari }}"
                placeholder="{{ ['masjid' => 'Cari nama, desa, atau alamat', 'majelis' => 'Cari nama, pengasuh, atau desa', 'wakaf' => 'Cari peruntukan, jenis, atau desa'][$jenis] }}"
                class="min-w-0 flex-1 border-0 bg-transparent px-0 py-4 text-lg font-semibold placeholder:font-normal placeholder:text-[#55645C]/70 focus:ring-0">
            <button class="shrink-0 px-2 font-bold hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F3D2E]">Cari</button>
        </form>

        <ul>
            @forelse ($data as $d)
                @php
                    $alamat = trim(($d->alamat ?? '') . ' ' . ($d->desa ? '(' . $d->desa . ')' : '')) ?: '-';
                    [$utama, $rincian] = match ($jenis) {
                        'masjid' => [$d->nama, ['Jenis' => ucfirst($d->jenis), 'Tahun berdiri' => $d->tahun_berdiri ?? '-', 'Alamat' => $alamat]],
                        'majelis' => [$d->nama, ['Pengasuh' => $d->pengasuh ?? '-', 'Tahun berdiri' => $d->tahun_berdiri ?? '-', 'Alamat' => $alamat]],
                        'wakaf' => [$d->peruntukan ?? '-', ['Jenis harta' => $d->jenis_harta ?? '-', 'Tahun ikrar' => $d->tgl_ikrar ? $d->tgl_ikrar->format('Y') : '-', 'Desa' => $d->desa ?? '-']],
                    };
                    $rincian['KUA'] = $d->arsip->kua->nama ?? '-';
                @endphp
                <li class="grid gap-4 border-b border-[#0F3D2E]/20 py-7 lg:grid-cols-12 lg:gap-8">
                    <div class="min-w-0 lg:col-span-5">
                        @if ($jenis === 'wakaf')
                            <p class="text-sm text-[#55645C]">Peruntukan</p>
                        @endif
                        <h2 class="font-display break-words text-2xl leading-tight sm:text-3xl">{{ $utama }}</h2>
                    </div>
                    <dl class="grid grid-cols-2 gap-4 text-sm lg:col-span-7 lg:grid-cols-4">
                        @foreach ($rincian as $label => $isi)
                            <div class="min-w-0 {{ in_array($label, ['Alamat', 'Desa', 'KUA']) ? 'col-span-2 lg:col-span-1' : '' }}">
                                <dt class="text-[#55645C]">{{ $label }}</dt>
                                <dd class="break-words font-bold">{{ $isi }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </li>
            @empty
                <li class="py-14 text-[#55645C]">
                    @if ($cari !== '')
                        Tidak ada data yang cocok dengan "{{ $cari }}".
                        <a href="{{ route('publik.daftar', $jenis) }}" class="font-bold text-[#0F3D2E] underline">Tampilkan semua data</a>
                    @else
                        Belum ada data yang bisa ditampilkan.
                    @endif
                </li>
            @endforelse
        </ul>

        <div class="mt-8">{{ $data->links() }}</div>
    </div>
</x-publik-layout>
