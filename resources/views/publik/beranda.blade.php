@php
    $kelasInput =
        'block mt-1 w-full rounded-md border-gray-300 shadow-sm text-sm py-2.5 focus:border-[#1B6B4A] focus:ring-[#1B6B4A]';

    // Baris contoh pada gambar halaman register (hiasan saja, bukan data)
    $barisContoh = [[52, 40, false], [64, 48, false], [44, 56, false], [58, 46, true], [50, 38, false]];

    // Error khusus form kontak (dipisah dari error form pencarian)
    $errKontak = $errors->getBag('kontak');
@endphp
<x-publik-layout judul="Pencarian Data Pernikahan">

    {{-- Bagian utama: judul dan formulir di kiri, halaman buku register di kanan --}}
    <section id="cari" class="scroll-mt-24 border-b border-[#0F3D2E]/15">
        <div class="max-w-6xl mx-auto px-4 py-12 lg:py-16 grid gap-14 lg:grid-cols-12 lg:items-center">

            <div class="lg:col-span-7">
                <p class="flex items-center gap-3 text-xs font-bold uppercase tracking-[0.2em] text-[#8A6D1F]">
                    <span class="h-px w-8 bg-[#8A6D1F]"></span> Arsip nikah
                </p>
                <h1 class="font-judul mt-4 text-4xl font-bold leading-[1.1] text-[#0F3D2E] sm:text-5xl lg:text-[3.4rem]">
                    Sudah tercatat<br class="hidden sm:block"> di arsip KUA?
                </h1>
                <p class="mt-5 max-w-xl text-lg leading-relaxed text-gray-700">
                    Cari catatan pernikahan dengan nama lengkap dan tanggal akad. Yang ditampilkan hanya
                    nama mempelai, tanggal dan tempat akad.
                </p>

                <form method="POST" action="{{ route('publik.nikah') }}#hasil" autocomplete="off"
                    class="mt-8 max-w-xl rounded-md border border-[#0F3D2E]/25 bg-white p-5 shadow-[5px_5px_0_0_rgba(15,61,46,0.12)]">
                    @csrf

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label for="nama" class="block text-sm font-semibold text-gray-800">Nama lengkap <span
                                    class="text-red-600">*</span></label>
                            <input id="nama" name="nama" type="text" value="{{ old('nama', $nama) }}"
                                required placeholder="Nama lengkap salah satu mempelai" class="{{ $kelasInput }}">
                            <x-input-error :messages="$errors->get('nama')" class="mt-1" />
                        </div>

                        <div>
                            <label for="tanggal_akad" class="block text-sm font-semibold text-gray-800">Tanggal akad
                                <span class="text-red-600">*</span></label>
                            <input id="tanggal_akad" name="tanggal_akad" type="date" required
                                value="{{ old('tanggal_akad', $tanggal) }}" class="{{ $kelasInput }}">
                            <x-input-error :messages="$errors->get('tanggal_akad')" class="mt-1" />
                        </div>

                        <div>
                            <label for="jawaban" class="block text-sm font-semibold text-gray-800">{{ $pertanyaan }}
                                <span class="text-red-600">*</span></label>
                            <input id="jawaban" name="jawaban" type="text" inputmode="numeric" required
                                placeholder="Jawaban" class="{{ $kelasInput }}">
                            <x-input-error :messages="$errors->get('jawaban')" class="mt-1" />
                        </div>

                        {{-- Kolom jebakan robot: disembunyikan dari manusia --}}
                        <div style="position:absolute;left:-9999px;top:-9999px;" aria-hidden="true">
                            <label for="situs">Jangan diisi</label>
                            <input id="situs" name="situs" type="text" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="sm:col-span-2">
                            <button type="submit"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-md bg-[#0F3D2E] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#1B6B4A] focus:outline-none focus:ring-2 focus:ring-[#1B6B4A] focus:ring-offset-2">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                    stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                                </svg>
                                Cari
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            {{-- Gambar halaman buku register (hiasan) --}}
            <div class="hidden lg:col-span-5 lg:block" aria-hidden="true">
                <div class="relative mx-auto w-full max-w-sm">
                    <div class="absolute inset-0 -rotate-3 rounded-sm bg-[#EAE1CC] ring-1 ring-[#0F3D2E]/10"></div>
                    <div
                        class="relative rotate-[2deg] rounded-sm bg-[#FFFDF7] p-5 shadow-[0_22px_40px_-14px_rgba(15,61,46,0.4)] ring-1 ring-[#0F3D2E]/15">

                        <div
                            class="grid grid-cols-[1.75rem_1fr_3.25rem_4.25rem] items-center gap-2 border-b-2 border-[#0F3D2E]/70 pb-2 text-[9px] font-bold uppercase tracking-wider text-[#0F3D2E]">
                            <span>No</span>
                            <span>Mempelai</span>
                            <span>Tgl akad</span>
                            <span>Tercatat di</span>
                        </div>

                        @foreach ($barisContoh as $i => [$lebarSuami, $lebarIstri, $sorot])
                            <div
                                class="grid grid-cols-[1.75rem_1fr_3.25rem_4.25rem] items-center gap-2 border-b border-[#0F3D2E]/15 py-3 {{ $sorot ? 'bg-amber-200/60 -mx-5 px-5' : '' }}">
                                <span
                                    class="font-mono text-[11px] text-[#0F3D2E]/50">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="flex flex-col gap-1.5">
                                    <span class="h-2 rounded-full {{ $sorot ? 'bg-[#0F3D2E]/60' : 'bg-[#0F3D2E]/20' }}"
                                        style="width: {{ $lebarSuami }}%"></span>
                                    <span class="h-2 rounded-full {{ $sorot ? 'bg-[#0F3D2E]/60' : 'bg-[#0F3D2E]/20' }}"
                                        style="width: {{ $lebarIstri }}%"></span>
                                </span>
                                <span
                                    class="h-2 rounded-full {{ $sorot ? 'bg-[#0F3D2E]/50' : 'bg-[#0F3D2E]/15' }}"></span>
                                <span
                                    class="h-2 rounded-full {{ $sorot ? 'bg-[#0F3D2E]/50' : 'bg-[#0F3D2E]/15' }}"></span>
                            </div>
                        @endforeach
                        <div class="h-6"></div>
                    </div>
                    <x-cap
                        class="absolute -bottom-7 -right-4 h-28 w-28 -rotate-12 text-[#1B6B4A]/85 mix-blend-multiply" />
                </div>
            </div>
        </div>
    </section>

    {{-- Hasil pencarian --}}
    @if ($hasil !== null)
        <section id="hasil" class="scroll-mt-24 border-b border-[#0F3D2E]/15">
            <div class="max-w-6xl mx-auto px-4 py-12">
                @if ($hasil->isEmpty())
                    <div class="max-w-2xl border-l-4 border-[#B8860B] bg-white p-6">
                        <p class="font-judul text-xl font-bold text-[#0F3D2E]">Data tidak ditemukan</p>
                        <p class="mt-2 text-sm leading-relaxed text-gray-700">
                            Tidak ada data yang cocok di arsip KUA yang terdaftar pada sistem ini. Hal ini
                            <strong>tidak berarti</strong> yang bersangkutan belum menikah, karena pernikahan bisa saja
                            tercatat di
                            KUA lain, belum dimasukkan ke sistem, atau penulisan namanya berbeda. Untuk kepastian,
                            hubungi KUA terkait.
                        </p>
                    </div>
                @else
                    <h2 class="font-judul text-2xl font-bold text-[#0F3D2E]">Ditemukan {{ $hasil->count() }} catatan
                    </h2>
                    <div class="mt-6 grid gap-5 md:grid-cols-2">
                        @foreach ($hasil as $h)
                            @php
                                $suami = $h->calonPengantin->firstWhere('peran', 'suami');
                                $istri = $h->calonPengantin->firstWhere('peran', 'istri');
                            @endphp
                            <div
                                class="relative overflow-hidden rounded-md border border-dashed border-[#0F3D2E]/40 bg-white p-6">
                                <x-cap class="absolute right-3 top-3 h-20 w-20 -rotate-12 text-[#1B6B4A]/70" />
                                <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-gray-500">Mempelai</p>
                                <p class="font-judul mt-1 max-w-[16rem] text-2xl font-bold leading-snug text-[#0F3D2E]">
                                    {{ $suami?->nama ?? '-' }} &amp; {{ $istri?->nama ?? '-' }}
                                </p>
                                <dl class="mt-5 grid grid-cols-2 gap-x-6 border-t border-[#0F3D2E]/15 pt-4 text-sm">
                                    <div>
                                        <dt class="text-xs text-gray-500">Tanggal akad</dt>
                                        <dd class="mt-0.5 font-semibold text-gray-900">
                                            {{ $h->tgl_akad ? $h->tgl_akad->translatedFormat('j F Y') : '-' }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-xs text-gray-500">Tercatat di</dt>
                                        <dd class="mt-0.5 font-semibold text-gray-900">
                                            {{ $h->arsip->kua->nama ?? '-' }}</dd>
                                    </div>
                                </dl>
                            </div>
                        @endforeach
                    </div>
                    @if ($hasil->count() >= 10)
                        <p class="mt-4 text-xs text-gray-500">Hasil dibatasi 10 data.</p>
                    @endif
                @endif
            </div>
        </section>
    @endif

    {{-- Ketentuan pencarian --}}
    <section id="ketentuan" class="scroll-mt-24 border-b border-[#0F3D2E]/15">
        <div class="max-w-6xl mx-auto px-4 py-12">
            <h2 class="font-judul text-2xl font-bold text-[#0F3D2E]">Ketentuan pencarian</h2>
            <ol class="mt-8 grid gap-8 md:grid-cols-3">
                <li class="border-t-2 border-[#0F3D2E] pt-4">
                    <span class="font-judul text-3xl font-bold text-[#B8860B]">1</span>
                    <p class="mt-2 font-semibold text-gray-900">Nama lengkap dan tanggal akad harus cocok</p>
                    <p class="mt-1 text-sm leading-relaxed text-gray-600">Pencarian dibatasi agar data pernikahan tidak
                        bisa ditelusuri sembarangan.</p>
                </li>
                <li class="border-t-2 border-[#0F3D2E] pt-4">
                    <span class="font-judul text-3xl font-bold text-[#B8860B]">2</span>
                    <p class="mt-2 font-semibold text-gray-900">Yang tampil hanya nama, tanggal dan tempat akad</p>
                    <p class="mt-1 text-sm leading-relaxed text-gray-600">NIK, alamat, dan data pribadi lain tidak
                        pernah ditampilkan kepada umum.</p>
                </li>
                <li class="border-t-2 border-[#0F3D2E] pt-4">
                    <span class="font-judul text-3xl font-bold text-[#B8860B]">3</span>
                    <p class="mt-2 font-semibold text-gray-900">Hasil bukan dokumen resmi</p>
                    <p class="mt-1 text-sm leading-relaxed text-gray-600">Untuk keperluan resmi, gunakan buku nikah
                        atau hubungi KUA yang bersangkutan.</p>
                </li>
            </ol>
        </div>
    </section>

    {{-- Kontak --}}
    <section id="kontak" class="scroll-mt-24">
        <div class="max-w-6xl mx-auto px-4 py-12 grid gap-10 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <h2 class="font-judul text-2xl font-bold text-[#0F3D2E]">Hubungi KUA Paiton</h2>
                <p class="mt-3 text-sm leading-relaxed text-gray-700">
                    Ada pertanyaan tentang data di arsip atau perlu koreksi? Tulis pesan di sini dan KUA akan
                    menerimanya lewat email.
                </p>
                <p class="mt-3 text-sm leading-relaxed text-gray-600">
                    Mohon <strong>jangan</strong> mencantumkan NIK atau data pribadi sensitif di dalam pesan.
                </p>
            </div>

            <div class="lg:col-span-7">
                @if (session('kontak_status'))
                    <div class="mb-4 rounded-md border-l-4 border-[#1B6B4A] bg-white p-4 text-sm text-gray-800">
                        {{ session('kontak_status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('publik.kontak') }}" autocomplete="off"
                    class="rounded-md border border-[#0F3D2E]/25 bg-white p-5 shadow-[5px_5px_0_0_rgba(15,61,46,0.12)]">
                    @csrf

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="pengirim" class="block text-sm font-semibold text-gray-800">Nama <span
                                    class="text-red-600">*</span></label>
                            <input id="pengirim" name="pengirim" type="text" value="{{ old('pengirim') }}"
                                required class="{{ $kelasInput }}">
                            <x-input-error :messages="$errKontak->get('pengirim')" class="mt-1" />
                        </div>

                        <div>
                            <label for="email_kontak" class="block text-sm font-semibold text-gray-800">Email <span
                                    class="text-red-600">*</span></label>
                            <input id="email_kontak" name="email" type="email" value="{{ old('email') }}"
                                required class="{{ $kelasInput }}">
                            <x-input-error :messages="$errKontak->get('email')" class="mt-1" />
                        </div>

                        <div class="sm:col-span-2">
                            <label for="pesan" class="block text-sm font-semibold text-gray-800">Pesan <span
                                    class="text-red-600">*</span></label>
                            <textarea id="pesan" name="pesan" rows="5" required maxlength="1500" class="{{ $kelasInput }}">{{ old('pesan') }}</textarea>
                            <x-input-error :messages="$errKontak->get('pesan')" class="mt-1" />
                        </div>

                        <div>
                            <label for="jawaban_kontak"
                                class="block text-sm font-semibold text-gray-800">{{ $pertanyaan }}
                                <span class="text-red-600">*</span></label>
                            <input id="jawaban_kontak" name="jawaban_kontak" type="text" inputmode="numeric"
                                required placeholder="Jawaban" class="{{ $kelasInput }}">
                            <x-input-error :messages="$errKontak->get('jawaban_kontak')" class="mt-1" />
                        </div>

                        {{-- Kolom jebakan robot: disembunyikan dari manusia --}}
                        <div style="position:absolute;left:-9999px;top:-9999px;" aria-hidden="true">
                            <label for="website">Jangan diisi</label>
                            <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="sm:col-span-2">
                            <button type="submit"
                                class="inline-flex w-full items-center justify-center rounded-md bg-[#0F3D2E] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#1B6B4A] focus:outline-none focus:ring-2 focus:ring-[#1B6B4A] focus:ring-offset-2">
                                Kirim pesan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>

</x-publik-layout>
