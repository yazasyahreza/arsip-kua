@php
    $kelasInput =
        'mt-1 block w-full rounded-none border-0 border-b-2 border-[#0F3D2E] bg-transparent px-0 py-3 text-xl font-bold placeholder:text-base placeholder:font-normal placeholder:text-[#55645C]/70 focus:border-amber-500 focus:ring-0 focus:shadow-[0_2px_0_0_#F59E0B]';

    $ketentuan = [
        ['Nama lengkap dan tanggal akad harus cocok', 'Agar data pernikahan tidak bisa ditelusuri sembarangan.'],
        ['Yang tampil hanya nama, tanggal, dan tempat akad', 'NIK, alamat, dan data pribadi lain tidak ditampilkan.'],
        ['Hasil bukan dokumen resmi', 'Untuk keperluan resmi, gunakan buku nikah atau hubungi KUA.'],
    ];

    // Pengunjung yang sudah mencari (atau terkena error validasi) dianggap sudah membaca ketentuan
    $adaError = $errors->hasAny(['nama', 'tanggal_akad', 'jawaban']);
    $sudahLewat = $hasil !== null || $adaError;

    $daftarData = [
        ['masjid', 'Masjid dan musala'],
        ['majelis', 'Majelis taklim'],
        ['wakaf', 'Tanah wakaf'],
    ];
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

        {{-- Judul utama --}}
        <section class="relative isolate overflow-hidden bg-[#0F3D2E] text-white">
            <x-pola-islami />
            <div class="mx-auto grid max-w-6xl gap-10 px-5 py-12 sm:px-8 sm:py-16 lg:grid-cols-12 lg:items-center">
                <div class="min-w-0 lg:col-span-7">
                    <h1 class="font-display text-[clamp(3rem,15vw,6.5rem)] leading-[0.95]">Sudah tercatat?</h1>
                    <p class="mt-6 max-w-lg text-lg leading-relaxed text-emerald-100">
                        Cek catatan pernikahan di arsip KUA Kecamatan Paiton dari rumah, cukup dengan nama lengkap dan tanggal akad.
                    </p>
                    <a href="#cari" class="mt-8 inline-block bg-amber-400 px-8 py-4 font-bold text-[#0F3D2E] transition hover:bg-white focus:outline-none focus-visible:ring-4 focus-visible:ring-white">
                        Cari data nikah
                    </a>
                </div>
                <div class="min-w-0 lg:col-span-5">
                    <x-mihrab-ayat jenis="nikah" />
                </div>
            </div>
        </section>

        {{-- Ketentuan di atas; di bawahnya formulir (kiri) dan hasil pencarian (kanan) --}}
        <section id="cari" class="mx-auto max-w-6xl scroll-mt-16 px-5 py-14 sm:px-8 sm:py-24">
            <h2 class="font-display text-4xl leading-none sm:text-6xl">Cari data pernikahan</h2>

            <div class="mt-10 border-t-2 border-[#0F3D2E] pt-10">

                    {{-- Langkah 1: ketentuan --}}
                    <div id="ketentuan" class="scroll-mt-20">
                        <div class="flex items-baseline gap-4">
                            <span class="font-display text-5xl leading-none text-amber-500" aria-hidden="true">1</span>
                            <h3 class="font-display text-2xl leading-tight">Setujui ketentuan</h3>
                        </div>

                        <ul class="mt-5 grid md:grid-cols-3 md:gap-8">
                            @foreach ($ketentuan as [$judulKetentuan, $isiKetentuan])
                                <li class="border-b border-[#0F3D2E]/15">
                                    <label class="flex cursor-pointer select-none items-start gap-4 py-4">
                                        <input type="checkbox" x-model="dibaca[{{ $loop->index }}]"
                                            class="mt-0.5 h-6 w-6 shrink-0 rounded-none border-2 border-[#0F3D2E] text-[#0F3D2E] focus:ring-amber-500">
                                        <span>
                                            <span class="block font-bold leading-snug">{{ $judulKetentuan }}</span>
                                            <span class="mt-1 block text-sm leading-relaxed text-[#55645C]">{{ $isiKetentuan }}</span>
                                        </span>
                                    </label>
                                </li>
                            @endforeach
                        </ul>

                        <div class="mt-4 grid grid-cols-3 gap-1.5" aria-hidden="true">
                            <template x-for="i in 3" :key="i">
                                <span class="h-1.5" :class="jumlah >= i ? 'bg-amber-400' : 'bg-[#0F3D2E]/10'"></span>
                            </template>
                        </div>
                        <p class="mt-2 text-sm font-bold tabular-nums" aria-live="polite" x-text="jumlah + ' dari 3 dicentang'"></p>
                    </div>

                <div class="mt-12 grid gap-10 lg:grid-cols-12 lg:gap-14">
                    {{-- Langkah 2: formulir --}}
                    <form method="POST" action="{{ route('publik.nikah') }}#hasil" autocomplete="off" class="min-w-0 lg:col-span-5">
                        @csrf

                        <div class="flex items-baseline gap-4">
                            <span class="font-display text-5xl leading-none text-amber-500" aria-hidden="true">2</span>
                            <h3 class="font-display text-2xl leading-tight">Isi data</h3>
                        </div>

                        <p x-show="!semua" x-cloak class="mt-4 text-sm text-[#55645C]">
                            Formulir terkunci sampai <a href="#ketentuan" class="font-bold text-[#0F3D2E] underline">ketiga ketentuan dicentang</a>.
                        </p>

                        <fieldset :disabled="!semua" class="mt-6 min-w-0 transition" :class="semua ? '' : 'opacity-40'">
                            <div class="grid grid-cols-1 gap-x-6 gap-y-7 sm:grid-cols-2">
                                <div class="sm:col-span-2">
                                    <label for="nama" class="block text-sm font-bold">Nama lengkap salah satu mempelai</label>
                                    <input id="nama" name="nama" type="text" value="{{ old('nama', $nama) }}" required
                                        placeholder="Tulis sesuai buku nikah" class="{{ $kelasInput }}">
                                    <x-input-error :messages="$errors->get('nama')" class="mt-2" />
                                </div>

                                <div class="min-w-0">
                                    <label for="tanggal_akad" class="block text-sm font-bold">Tanggal akad</label>
                                    <input id="tanggal_akad" name="tanggal_akad" type="date" required
                                        value="{{ old('tanggal_akad', $tanggal) }}" class="{{ $kelasInput }}">
                                    <x-input-error :messages="$errors->get('tanggal_akad')" class="mt-2" />
                                </div>

                                <div class="min-w-0">
                                    <label for="jawaban" class="block text-sm font-bold">{{ $pertanyaan }}</label>
                                    <input id="jawaban" name="jawaban" type="text" inputmode="numeric" required
                                        placeholder="Tulis angkanya" class="{{ $kelasInput }}">
                                    <x-input-error :messages="$errors->get('jawaban')" class="mt-2" />
                                </div>

                                {{-- Kolom jebakan robot: disembunyikan dari manusia --}}
                                <div style="position:absolute;left:-9999px;top:-9999px;" aria-hidden="true">
                                    <label for="situs">Jangan diisi</label>
                                    <input id="situs" name="situs" type="text" tabindex="-1" autocomplete="off">
                                </div>

                                <div class="sm:col-span-2">
                                    <button type="submit"
                                        class="w-full bg-[#0F3D2E] px-6 py-4 text-base font-bold text-white transition hover:bg-[#1B6B4A] focus:outline-none focus-visible:ring-4 focus-visible:ring-amber-400 disabled:cursor-not-allowed">
                                        Cari data
                                    </button>
                                </div>
                        </div>
                        </fieldset>
                    </form>

                {{-- Hasil pencarian --}}
                <div id="hasil" class="min-w-0 scroll-mt-20 lg:col-span-7" aria-live="polite">
                    @if ($hasil === null)
                        <div class="flex h-full min-h-[16rem] flex-col justify-between gap-10 bg-[#EEF3EF] p-6 sm:p-10">
                            <p class="font-bold">Hasil pencarian</p>
                            <div>
                                <p class="font-display text-4xl leading-none text-[#0F3D2E]/30 sm:text-6xl">Belum ada pencarian</p>
                                <p class="mt-4 max-w-sm text-sm leading-relaxed text-[#55645C]">Nama mempelai, tanggal akad, dan KUA tempat tercatat akan tampil di sini.</p>
                            </div>
                        </div>
                    @elseif ($hasil->isEmpty())
                        <div class="h-full border-t-8 border-amber-400 bg-[#EEF3EF] p-6 sm:p-10">
                            <h3 class="font-display text-4xl leading-none sm:text-5xl">Data tidak ditemukan</h3>
                            <p class="mt-6 leading-relaxed text-[#55645C]">
                                Tidak ada data yang cocok di arsip KUA yang terdaftar pada sistem ini. Hal ini
                                <strong class="text-[#0F3D2E]">tidak berarti</strong> yang bersangkutan belum menikah, karena pernikahan bisa saja
                                tercatat di KUA lain, belum dimasukkan ke sistem, atau penulisan namanya berbeda.
                                Untuk kepastian, <a href="#kontak" class="font-bold text-[#0F3D2E] underline">hubungi petugas</a>.
                            </p>
                        </div>
                    @else
                        <div class="h-full border-t-8 border-[#0F3D2E] bg-[#EEF3EF] p-6 sm:p-10">
                            <h3 class="font-bold">{{ $hasil->count() }} catatan ditemukan</h3>

                            <ul class="mt-4">
                                @foreach ($hasil as $h)
                                    @php
                                        $suami = $h->calonPengantin->firstWhere('peran', 'suami');
                                        $istri = $h->calonPengantin->firstWhere('peran', 'istri');
                                    @endphp
                                    <li class="border-t border-[#0F3D2E]/20 py-7 last:pb-0">
                                        <dl class="space-y-5">
                                            @foreach (['Suami' => $suami, 'Istri' => $istri] as $peran => $mempelai)
                                                <div>
                                                    <dt class="text-sm font-bold text-[#55645C]">{{ $peran }}</dt>
                                                    <dd class="font-display mt-1 break-words text-3xl leading-[1.05] sm:text-5xl">{{ $mempelai?->nama ?? '-' }}</dd>
                                                </div>
                                            @endforeach
                                        </dl>
                                        <dl class="mt-6 grid grid-cols-2 gap-4 border-t border-[#0F3D2E]/20 pt-5">
                                            <div>
                                                <dt class="text-sm text-[#55645C]">Tanggal akad</dt>
                                                <dd class="text-lg font-bold">{{ $h->tgl_akad ? $h->tgl_akad->translatedFormat('j F Y') : '-' }}</dd>
                                            </div>
                                            <div>
                                                <dt class="text-sm text-[#55645C]">Tercatat di</dt>
                                                <dd class="text-lg font-bold">{{ $h->arsip->kua->nama ?? '-' }}</dd>
                                            </div>
                                        </dl>
                                    </li>
                                @endforeach
                            </ul>

                            @if ($hasil->count() >= 10)
                                <p class="mt-6 text-sm text-[#55645C]">Hasil dibatasi 10 data.</p>
                            @endif
                        </div>
                    @endif
                </div>
                </div>
            </div>
        </section>

        {{-- Daftar data lembaga --}}
        <nav aria-label="Daftar data" class="mx-auto max-w-6xl px-5 pb-16 sm:px-8 sm:pb-28">
            <h2 class="font-display text-3xl leading-none sm:text-5xl">Data lain yang bisa dilihat</h2>
            <ul class="mt-8 grid border-t-2 border-[#0F3D2E] md:grid-cols-3">
                @foreach ($daftarData as [$slug, $nama_data])
                    <li class="border-b border-[#0F3D2E]/20 md:border-b-0 md:border-r md:last:border-r-0">
                        <a href="{{ route('publik.daftar', $slug) }}"
                            class="flex h-full items-center justify-between gap-4 py-5 transition-colors hover:bg-[#0F3D2E] hover:px-5 hover:text-white focus:outline-none focus-visible:ring-4 focus-visible:ring-inset focus-visible:ring-amber-400 md:flex-col-reverse md:items-start md:justify-end md:px-6 md:py-8 md:hover:px-6">
                            <span class="text-lg font-bold">{{ $nama_data }}</span>
                            <span class="font-display text-6xl leading-none tabular-nums md:text-8xl">{{ $jumlah[$slug] }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
            <p class="mt-3 text-sm text-[#55645C]">Angka menunjukkan jumlah data yang bisa dilihat publik.</p>
        </nav>
    </div>
</x-publik-layout>
