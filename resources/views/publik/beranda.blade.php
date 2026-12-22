@php
    $kelasInput =
        'block mt-1 w-full rounded-md border-gray-300 shadow-sm text-sm py-2.5 focus:border-[#1B6B4A] focus:ring-[#1B6B4A]';

    // Baris contoh pada halaman register kosong (hiasan saja, bukan data)
    $barisContoh = [[52, 40, false], [64, 48, false], [44, 56, false], [58, 46, true]];

    $ketentuan = [
        [
            'Nama lengkap dan tanggal akad harus cocok',
            'Pencarian dibatasi agar data pernikahan tidak bisa ditelusuri sembarangan.',
        ],
        [
            'Yang tampil hanya nama, tanggal dan tempat akad',
            'NIK, alamat, dan data pribadi lain tidak pernah ditampilkan kepada umum.',
        ],
        ['Hasil bukan dokumen resmi', 'Untuk keperluan resmi, gunakan buku nikah atau hubungi KUA yang bersangkutan.'],
    ];

    // Pengunjung yang sudah mencari (atau terkena error validasi) dianggap sudah membaca ketentuan
    $adaError = $errors->hasAny(['nama', 'tanggal_akad', 'jawaban']);
    $sudahLewat = $hasil !== null || $adaError;
@endphp
<x-publik-layout judul="Pencarian Data Pernikahan">

    <div x-data="{
        dibaca: [{{ $sudahLewat ? 'true, true, true' : 'false, false, false' }}],
        get semua() { return this.dibaca.every(Boolean) },
        get jumlah() { return this.dibaca.filter(Boolean).length },
        simpan() {
            try { sessionStorage.setItem('ketentuan_dibaca', '1'); } catch (e) {}
        },
        init() {
            try {
                if (sessionStorage.getItem('ketentuan_dibaca') === '1') this.dibaca = [true, true, true];
            } catch (e) {}
            if (this.semua) this.simpan();
            this.$watch('dibaca', () => { if (this.semua) this.simpan(); });
            @if($adaError)
            this.$nextTick(() => document.getElementById('cari').scrollIntoView());
            @endif
        }
    }">

        {{-- 1. Ketentuan pencarian: harus ditandai sudah dibaca sebelum memakai formulir --}}
        <section id="ketentuan" class="scroll-mt-24 border-b border-[#0F3D2E]/15">
            <div class="max-w-6xl mx-auto px-4 pt-12 pb-12 lg:pt-16">
                <p class="flex items-center gap-3 text-xs font-bold uppercase tracking-[0.2em] text-[#8A6D1F]">
                    <span class="h-px w-8 bg-[#8A6D1F]"></span> Arsip nikah
                </p>
                <h1 class="font-judul mt-4 text-4xl font-bold leading-[1.1] text-[#0F3D2E] sm:text-5xl lg:text-[3.4rem]">
                    Sudah tercatat<br class="hidden sm:block"> di arsip KUA?
                </h1>
                <p class="mt-5 max-w-2xl text-lg leading-relaxed text-gray-700">
                    Cari catatan pernikahan dengan nama lengkap dan tanggal akad. Baca dulu tiga ketentuan singkat
                    berikut dan tandai satu per satu agar pencarian Anda tepat.
                </p>

                <div class="relative mt-10">
                    {{-- Garis putus-putus penghubung antar langkah (hanya layar lebar) --}}
                    <div class="absolute left-10 right-10 top-10 hidden border-t-2 border-dashed border-[#0F3D2E]/30 md:block"
                        aria-hidden="true"></div>

                    <ol class="relative grid gap-5 md:grid-cols-3">
                        @foreach ($ketentuan as [$judulKetentuan, $isiKetentuan])
                            @php $i = $loop->index; @endphp
                            <li>
                                <label
                                    class="block h-full cursor-pointer select-none rounded-md border-2 border-dashed p-4 transition"
                                    :class="dibaca[{{ $i }}] ? 'border-[#1B6B4A]' :
                                        'border-[#0F3D2E]/30 hover:border-[#0F3D2E]/60'">

                                    <input type="checkbox" x-model="dibaca[{{ $i }}]" class="peer sr-only">

                                    <span
                                        class="relative z-10 flex h-12 w-12 items-center justify-center rounded-full border-2 transition peer-focus-visible:ring-2 peer-focus-visible:ring-[#1B6B4A] peer-focus-visible:ring-offset-2"
                                        :class="dibaca[{{ $i }}] ? 'border-[#1B6B4A] bg-[#1B6B4A] text-white' :
                                            'border-[#0F3D2E] bg-[#F6F1E7] text-[#B8860B]'">
                                        <span x-show="!dibaca[{{ $i }}]"
                                            class="font-judul text-xl font-bold">{{ $loop->iteration }}</span>
                                        <svg x-show="dibaca[{{ $i }}]" x-cloak class="h-6 w-6" fill="none"
                                            viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"
                                            aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="m4.5 12.75 6 6 9-13.5" />
                                        </svg>
                                    </span>

                                    <span class="mt-4 block font-semibold text-gray-900">{{ $judulKetentuan }}</span>
                                    <span
                                        class="mt-1 block text-sm leading-relaxed text-gray-600">{{ $isiKetentuan }}</span>

                                    <span class="mt-4 inline-flex items-center gap-2 text-xs font-semibold"
                                        :class="dibaca[{{ $i }}] ? 'text-[#1B6B4A]' : 'text-[#0F3D2E]'">
                                        <span
                                            class="flex h-5 w-5 items-center justify-center rounded border-2 transition"
                                            :class="dibaca[{{ $i }}] ? 'border-[#1B6B4A] bg-[#1B6B4A] text-white' :
                                                'border-[#0F3D2E]/60 bg-white'">
                                            <svg x-show="dibaca[{{ $i }}]" x-cloak class="h-3.5 w-3.5"
                                                fill="none" viewBox="0 0 24 24" stroke-width="3.5"
                                                stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="m4.5 12.75 6 6 9-13.5" />
                                            </svg>
                                        </span>
                                        <span
                                            x-text="dibaca[{{ $i }}] ? 'Sudah dibaca' : 'Tandai sudah dibaca'"></span>
                                    </span>
                                </label>
                            </li>
                        @endforeach
                    </ol>
                </div>

                <div class="mt-10 flex flex-wrap items-center gap-x-6 gap-y-4">
                    <a href="#cari" :aria-disabled="!semua" :tabindex="semua ? 0 : -1"
                        class="inline-flex items-center gap-2 rounded-md border-2 px-5 py-2.5 text-sm font-semibold transition"
                        :class="semua
                            ?
                            'border-[#0F3D2E] bg-[#0F3D2E] text-white hover:bg-[#1B6B4A] hover:border-[#1B6B4A]' :
                            'pointer-events-none border-[#0F3D2E]/25 text-[#0F3D2E]/40'">
                        Lanjut ke formulir pencarian <span aria-hidden="true">&darr;</span>
                    </a>

                    <div class="flex items-center gap-3 text-sm text-gray-600" aria-live="polite">
                        <span class="h-2 w-28 overflow-hidden rounded-full bg-[#0F3D2E]/15">
                            <span class="block h-full rounded-full bg-[#1B6B4A] transition-all duration-300"
                                :style="'width:' + (jumlah / 3 * 100) + '%'"></span>
                        </span>
                        <span
                            x-text="semua ? 'Terima kasih, formulir sudah terbuka.' : jumlah + ' dari 3 ketentuan dibaca'"></span>
                    </div>
                </div>
            </div>
        </section>

        {{-- 2. Meja kerja: formulir di kiri, halaman register (hasil) di kanan --}}
        <section id="cari" class="scroll-mt-24 bg-[#EFE8D8]/40">
            <div class="max-w-6xl mx-auto px-4 py-12 grid gap-10 lg:grid-cols-12 lg:items-start">

                {{-- Formulir --}}
                <div class="lg:col-span-5">
                    <form method="POST" action="{{ route('publik.nikah') }}#hasil" autocomplete="off"
                        class="rounded-md border border-[#0F3D2E]/25 bg-white p-5 shadow-[5px_5px_0_0_rgba(15,61,46,0.12)]">
                        @csrf

                        <div class="mb-4 border-b border-dashed border-[#0F3D2E]/30 pb-3">
                            <h2 class="font-judul text-xl font-bold text-[#0F3D2E]">Formulir pencarian</h2>
                            <p class="mt-0.5 text-xs text-gray-500">Isi semua kolom bertanda <span
                                    class="text-red-600">*</span>, lalu tekan Cari.</p>
                        </div>

                        {{-- Pesan saat formulir masih terkunci --}}
                        <div x-show="!semua" x-cloak
                            class="mb-4 flex items-start gap-3 rounded-md border-l-4 border-[#B8860B] bg-[#FFF8E6] p-3 text-sm text-gray-800">
                            <svg class="mt-0.5 h-5 w-5 shrink-0 text-[#8A6D1F]" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                            </svg>
                            <p>
                                Formulir terkunci. Baca dan tandai <strong>tiga ketentuan</strong> terlebih dahulu.
                                <a href="#ketentuan" class="font-semibold text-[#0F3D2E] underline">Kembali ke
                                    ketentuan</a>
                            </p>
                        </div>

                        <fieldset :disabled="!semua" class="min-w-0 transition" :class="semua ? '' : 'opacity-50'">
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div class="sm:col-span-2">
                                    <label for="nama" class="block text-sm font-semibold text-gray-800">Nama lengkap
                                        <span class="text-red-600">*</span></label>
                                    <input id="nama" name="nama" type="text"
                                        value="{{ old('nama', $nama) }}" required
                                        placeholder="Nama lengkap salah satu mempelai" class="{{ $kelasInput }}">
                                    <x-input-error :messages="$errors->get('nama')" class="mt-1" />
                                </div>

                                <div>
                                    <label for="tanggal_akad" class="block text-sm font-semibold text-gray-800">Tanggal
                                        akad <span class="text-red-600">*</span></label>
                                    <input id="tanggal_akad" name="tanggal_akad" type="date" required
                                        value="{{ old('tanggal_akad', $tanggal) }}" class="{{ $kelasInput }}">
                                    <x-input-error :messages="$errors->get('tanggal_akad')" class="mt-1" />
                                </div>

                                <div>
                                    <label for="jawaban"
                                        class="block text-sm font-semibold text-gray-800">{{ $pertanyaan }} <span
                                            class="text-red-600">*</span></label>
                                    <input id="jawaban" name="jawaban" type="text" inputmode="numeric" required
                                        placeholder="Jawaban" class="{{ $kelasInput }}">
                                    <x-input-error :messages="$errors->get('jawaban')" class="mt-1" />
                                </div>

                                {{-- Kolom jebakan robot: disembunyikan dari manusia --}}
                                <div style="position:absolute;left:-9999px;top:-9999px;" aria-hidden="true">
                                    <label for="situs">Jangan diisi</label>
                                    <input id="situs" name="situs" type="text" tabindex="-1"
                                        autocomplete="off">
                                </div>

                                <div class="sm:col-span-2">
                                    <button type="submit"
                                        class="inline-flex w-full items-center justify-center gap-2 rounded-md bg-[#0F3D2E] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#1B6B4A] focus:outline-none focus:ring-2 focus:ring-[#1B6B4A] focus:ring-offset-2 disabled:cursor-not-allowed">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                            stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                                        </svg>
                                        Cari
                                    </button>
                                </div>
                            </div>
                        </fieldset>
                    </form>
                </div>

                {{-- Halaman register: tempat hasil pencarian tercatat --}}
                <div id="hasil" class="scroll-mt-24 lg:col-span-7">
                    <div class="relative">
                        <div class="absolute inset-0 -rotate-1 rounded-sm bg-[#EAE1CC] ring-1 ring-[#0F3D2E]/10"
                            aria-hidden="true"></div>

                        <div
                            class="relative rounded-sm bg-[#FFFDF7] p-5 shadow-[0_22px_40px_-14px_rgba(15,61,46,0.4)] ring-1 ring-[#0F3D2E]/15 sm:p-6 {{ $hasil !== null && $hasil->isNotEmpty() ? 'pb-16' : '' }}">

                            <div class="flex items-end justify-between gap-4 border-b-2 border-[#0F3D2E]/70 pb-2">
                                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#0F3D2E]">
                                    Register nikah &middot; Hasil pencarian
                                </p>
                                <p class="font-mono text-[11px] text-[#0F3D2E]/60">
                                    {{ $hasil === null ? 'menunggu pencarian' : $hasil->count() . ' catatan' }}
                                </p>
                            </div>

                            @if ($hasil === null)
                                {{-- Belum mencari: halaman register kosong --}}
                                <div aria-hidden="true">
                                    @foreach ($barisContoh as $i => [$lebarSuami, $lebarIstri, $sorot])
                                        <div
                                            class="grid grid-cols-[2rem_1fr_5rem] items-center gap-3 border-b border-[#0F3D2E]/15 py-3.5 {{ $sorot ? 'bg-amber-200/50 -mx-5 px-5 sm:-mx-6 sm:px-6' : '' }}">
                                            <span
                                                class="font-mono text-[11px] text-[#0F3D2E]/40">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                            <span class="flex flex-col gap-1.5">
                                                <span
                                                    class="h-2 rounded-full {{ $sorot ? 'bg-[#0F3D2E]/50' : 'bg-[#0F3D2E]/15' }}"
                                                    style="width: {{ $lebarSuami }}%"></span>
                                                <span
                                                    class="h-2 rounded-full {{ $sorot ? 'bg-[#0F3D2E]/50' : 'bg-[#0F3D2E]/15' }}"
                                                    style="width: {{ $lebarIstri }}%"></span>
                                            </span>
                                            <span
                                                class="h-2 rounded-full {{ $sorot ? 'bg-[#0F3D2E]/40' : 'bg-[#0F3D2E]/10' }}"></span>
                                        </div>
                                    @endforeach
                                </div>
                                <p class="mt-6 text-center text-sm text-gray-500">
                                    Isi formulir pencarian, lalu tekan <strong class="text-[#0F3D2E]">Cari</strong>.<br
                                        class="hidden sm:block">
                                    Hasilnya akan tercatat di halaman ini.
                                </p>
                            @elseif ($hasil->isEmpty())
                                {{-- Tidak ditemukan: pesan netral --}}
                                <div class="mt-6 border-l-4 border-[#B8860B] bg-white p-5">
                                    <p class="font-judul text-xl font-bold text-[#0F3D2E]">Data tidak ditemukan</p>
                                    <p class="mt-2 text-sm leading-relaxed text-gray-700">
                                        Tidak ada data yang cocok di arsip KUA yang terdaftar pada sistem ini. Hal ini
                                        <strong>tidak berarti</strong> yang bersangkutan belum menikah, karena
                                        pernikahan bisa saja tercatat di KUA lain, belum dimasukkan ke sistem, atau
                                        penulisan namanya berbeda. Untuk kepastian, hubungi KUA terkait.
                                    </p>
                                </div>
                            @else
                                {{-- Ditemukan: tiap hasil menjadi satu baris register --}}
                                <ol>
                                    @foreach ($hasil as $h)
                                        @php
                                            $suami = $h->calonPengantin->firstWhere('peran', 'suami');
                                            $istri = $h->calonPengantin->firstWhere('peran', 'istri');
                                        @endphp
                                        <li
                                            class="grid grid-cols-[2rem_1fr] gap-x-3 gap-y-2 border-b border-[#0F3D2E]/15 py-4 transition hover:bg-amber-100/50 sm:grid-cols-[2rem_1fr_9rem]">
                                            <span
                                                class="pt-1 font-mono text-[11px] text-[#0F3D2E]/50">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>

                                            <div>
                                                <p
                                                    class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400">
                                                    Mempelai</p>
                                                <p class="font-judul text-xl font-bold leading-snug text-[#0F3D2E]">
                                                    {{ $suami?->nama ?? '-' }} &amp; {{ $istri?->nama ?? '-' }}
                                                </p>
                                                <p class="mt-1 text-xs text-gray-500">Tercatat di
                                                    <span
                                                        class="font-semibold text-gray-700">{{ $h->arsip->kua->nama ?? '-' }}</span>
                                                </p>
                                            </div>

                                            <div class="col-start-2 sm:col-start-3 sm:text-right">
                                                <p
                                                    class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400">
                                                    Tanggal akad</p>
                                                <p class="text-sm font-semibold text-gray-900">
                                                    {{ $h->tgl_akad ? $h->tgl_akad->translatedFormat('j F Y') : '-' }}
                                                </p>
                                            </div>
                                        </li>
                                    @endforeach
                                </ol>

                                @if ($hasil->count() >= 10)
                                    <p class="mt-4 text-xs text-gray-500">Hasil dibatasi 10 data.</p>
                                @endif
                            @endif
                        </div>

                        {{-- Cap muncul hanya bila ada catatan yang ditemukan --}}
                        @if ($hasil !== null && $hasil->isNotEmpty())
                            <x-cap
                                class="pointer-events-none absolute -bottom-6 -right-3 h-28 w-28 -rotate-12 text-[#1B6B4A]/85 mix-blend-multiply" />
                        @endif
                    </div>
                </div>
            </div>
        </section>

    </div>
</x-publik-layout>
