@props(['judul' => 'KUA Paiton'])
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $judul }} | KUA Paiton</title>
    <meta name="robots" content="noindex, nofollow">
    @include('components.gaya-tema')
    <link href="https://fonts.bunny.net/css?family=archivo-black:400|dm-sans:400,500,700|amiri:400,700&display=swap" rel="stylesheet">
    <style>
        /* Halaman publik: DM Sans untuk teks, Archivo Black untuk judul dan angka */
        body { font-family: 'DM Sans', ui-sans-serif, system-ui, sans-serif; }
        .font-display { font-family: 'Archivo Black', 'Arial Black', ui-sans-serif, sans-serif; font-weight: 400; letter-spacing: -0.02em; }
        .font-arab { font-family: 'Amiri', 'Traditional Arabic', serif; }
    </style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="antialiased bg-white text-[#0F3D2E] min-h-screen flex flex-col">
    @php
        $jenisAktif = request()->route('jenis');
        $menu = [
            ['Pernikahan', route('beranda'), request()->routeIs('beranda', 'publik.nikah')],
            ['Masjid', route('publik.daftar', 'masjid'), $jenisAktif === 'masjid'],
            ['Majelis Taklim', route('publik.daftar', 'majelis'), $jenisAktif === 'majelis'],
            ['Wakaf', route('publik.daftar', 'wakaf'), $jenisAktif === 'wakaf'],
        ];

        // Kontak WhatsApp petugas (dari config/kontak.php), nomor dinormalkan ke format 62...
        $petugasWa = collect(config('kontak.petugas', []))->map(function ($p) {
            $digit = preg_replace('/\D/', '', $p['nomor']);
            if (str_starts_with($digit, '0')) {
                $digit = '62' . substr($digit, 1);
            } elseif (str_starts_with($digit, '8')) {
                $digit = '62' . $digit;
            }

            $pesan = "Assalamu'alaikum, saya ingin bertanya tentang arsip {$p['bidang']} KUA Paiton.";

            return $p + ['link' => 'https://wa.me/' . $digit . '?text=' . rawurlencode($pesan)];
        });
    @endphp

    <header x-data="{ menu: false }" class="sticky top-0 z-40 border-b-2 border-[#0F3D2E] bg-white">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-5 sm:px-8">
            <a href="{{ route('beranda') }}" class="font-display text-xl">KUA Paiton</a>

            <nav class="hidden h-full items-stretch gap-8 text-sm md:flex">
                @foreach ($menu as [$teks, $url, $aktif])
                    <a href="{{ $url }}" @if ($aktif) aria-current="page" @endif
                        class="flex items-center border-b-[3px] pt-[3px] font-semibold transition {{ $aktif ? 'border-amber-400' : 'border-transparent text-[#55645C] hover:border-[#0F3D2E] hover:text-[#0F3D2E]' }}">
                        {{ $teks }}
                    </a>
                @endforeach
            </nav>

            <button @click="menu = !menu" type="button" class="-mr-2 p-2 text-sm font-bold md:hidden" :aria-expanded="menu">
                <span x-text="menu ? 'Tutup' : 'Menu'">Menu</span>
            </button>
        </div>

        <nav x-show="menu" x-cloak class="border-t border-[#0F3D2E]/15 px-5 md:hidden">
            @foreach ($menu as [$teks, $url, $aktif])
                <a href="{{ $url }}" @if ($aktif) aria-current="page" @endif
                    class="font-display flex items-center justify-between border-b border-[#0F3D2E]/10 py-3 text-2xl last:border-0">
                    {{ $teks }}
                    @if ($aktif) <span class="h-2.5 w-2.5 bg-amber-400" aria-hidden="true"></span> @endif
                </a>
            @endforeach
        </nav>
    </header>

    <main class="flex-1">
        {{ $slot }}
    </main>

    <footer id="kontak" class="relative isolate scroll-mt-20 overflow-hidden bg-[#0F3D2E] text-white">
        <x-pola-islami id="bintang-footer" />
        <div class="mx-auto max-w-6xl px-5 py-14 sm:px-8 sm:py-20">
            @if ($petugasWa->isNotEmpty())
                <div class="grid gap-8 lg:grid-cols-12 lg:gap-12">
                    <div class="lg:col-span-4">
                        <h2 class="font-display text-4xl leading-none sm:text-5xl">Hubungi petugas</h2>
                        <p class="mt-4 max-w-xs text-emerald-100/80">Pilih petugas sesuai keperluan, lalu tanyakan lewat WhatsApp.</p>
                    </div>
                    <ul class="border-t border-white/20 lg:col-span-8">
                        @foreach ($petugasWa as $p)
                            <li class="border-b border-white/20">
                                <a href="{{ $p['link'] }}" target="_blank" rel="noopener noreferrer"
                                    class="group flex flex-col gap-1 py-5 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 sm:flex-row sm:items-baseline sm:justify-between sm:gap-6">
                                    <span class="text-sm text-emerald-100/80">
                                        <span class="font-semibold">{{ $p['jabatan'] }}</span>
                                        @if (!empty($p['nama']))
                                            <span class="block">{{ $p['nama'] }}</span>
                                        @endif
                                    </span>
                                    <span class="font-display text-3xl tabular-nums transition group-hover:text-amber-300 sm:text-4xl">{{ $p['nomor'] }}</span>
                                    <span class="sr-only">Chat WhatsApp</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="{{ $petugasWa->isNotEmpty() ? 'mt-14' : '' }} flex flex-col gap-4 text-sm text-emerald-100/80 sm:flex-row sm:items-end sm:justify-between sm:gap-10">
                <p><strong class="font-display block text-2xl font-normal text-white">KUA Kecamatan Paiton</strong>Informasi arsip pernikahan, wakaf, masjid, dan majelis taklim.</p>
                <p class="sm:max-w-sm sm:text-right">Informasi di situs ini bukan pengganti buku nikah, akta, atau dokumen resmi lainnya.</p>
            </div>
        </div>
    </footer>
</body>

</html>
