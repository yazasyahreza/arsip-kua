@props(['judul' => 'KUA Paiton'])
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $judul }} | KUA Paiton</title>
    <meta name="robots" content="noindex, nofollow">
    @include('components.gaya-tema')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="antialiased bg-[#F6F1E7] text-gray-900 min-h-screen flex flex-col">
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

    <header x-data="{ menu: false }"
        class="sticky top-0 z-40 bg-[#F6F1E7] border-b-[3px] border-double border-[#0F3D2E]/50">
        <div class="max-w-6xl mx-auto px-4">
            <div class="flex h-16 items-center justify-between">
                <a href="{{ route('beranda') }}" class="flex items-center gap-3">
                    <span
                        class="flex h-9 w-9 items-center justify-center rounded-full border-2 border-[#0F3D2E] text-[#0F3D2E]">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                            stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5" aria-hidden="true">
                            <path d="M4 20h16M6 20v-6a6 6 0 0 1 12 0v6M12 4v4M10.5 5.5h3" />
                        </svg>
                    </span>
                    <span class="leading-tight">
                        <span class="font-judul block text-lg font-bold text-[#0F3D2E]">KUA Paiton</span>
                        <span class="block text-[11px] text-gray-600">Kecamatan Paiton</span>
                    </span>
                </a>

                <nav class="hidden md:flex items-center gap-1 text-sm">
                    @foreach ($menu as [$teks, $url, $aktif])
                        <a href="{{ $url }}"
                            class="px-3 py-2 transition {{ $aktif ? 'font-semibold text-[#0F3D2E] underline decoration-2 underline-offset-[10px]' : 'font-medium text-[#0F3D2E]/70 hover:text-[#0F3D2E]' }}">
                            {{ $teks }}
                        </a>
                    @endforeach
                </nav>

                <button @click="menu = !menu" type="button"
                    class="md:hidden rounded-md p-2 text-[#0F3D2E] hover:bg-[#0F3D2E]/10" aria-label="Menu"
                    :aria-expanded="menu">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"
                        aria-hidden="true">
                        <path x-show="!menu" stroke-linecap="round" stroke-linejoin="round"
                            d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5" />
                        <path x-show="menu" x-cloak stroke-linecap="round" stroke-linejoin="round"
                            d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <div x-show="menu" x-cloak x-transition class="md:hidden border-t border-[#0F3D2E]/15 px-4 pb-4 pt-2">
            @foreach ($menu as [$teks, $url, $aktif])
                <a href="{{ $url }}"
                    class="block border-b border-dashed border-[#0F3D2E]/20 py-3 text-sm {{ $aktif ? 'font-bold text-[#0F3D2E]' : 'font-medium text-[#0F3D2E]/75' }}">
                    {{ $teks }}
                </a>
            @endforeach
        </div>
    </header>

    <main class="flex-1">
        {{ $slot }}
    </main>

    <footer id="kontak" class="border-t-[3px] border-double border-[#0F3D2E]/50 bg-[#EFE8D8]">
        <div class="max-w-6xl mx-auto px-4 pt-10 pb-6">

            @if ($petugasWa->isNotEmpty())
                <div class="flex items-start gap-3">
                    <span
                        class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-full border-2 border-[#0F3D2E] text-[#0F3D2E]">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"
                            aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a5.969 5.969 0 0 1-.474-.065 4.48 4.48 0 0 0 .978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z" />
                        </svg>
                    </span>
                    <div>
                        <h2 class="font-judul text-xl font-bold text-[#0F3D2E]">Hubungi petugas KUA Paiton</h2>
                        <p class="mt-0.5 text-sm text-gray-600">
                            Ada pertanyaan tentang data arsip? Hubungi petugas sesuai bidangnya lewat WhatsApp.
                        </p>
                    </div>
                </div>

                <ul class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($petugasWa as $p)
                        <li>
                            <a href="{{ $p['link'] }}" target="_blank" rel="noopener noreferrer"
                                class="group block h-full rounded-md border border-dashed border-[#0F3D2E]/40 bg-[#F6F1E7] p-4 transition hover:border-solid hover:border-[#0F3D2E] hover:bg-white">
                                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#8A6D1F]">
                                    {{ $p['jabatan'] }}</p>
                                @if (!empty($p['nama']))
                                    <p class="mt-1 text-sm font-semibold text-gray-900">{{ $p['nama'] }}</p>
                                @endif
                                <p class="mt-1 font-mono text-sm font-semibold text-[#0F3D2E]">{{ $p['nomor'] }}</p>
                                <p class="mt-2 text-xs font-semibold text-[#1B6B4A] group-hover:underline">Chat WhatsApp
                                    &rarr;</p>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif

            <div
                class="mt-8 flex flex-col gap-2 border-t border-[#0F3D2E]/20 pt-5 text-xs text-gray-600 sm:flex-row sm:items-center sm:justify-between">
                <p><span class="font-judul font-bold text-[#0F3D2E]">KUA Kecamatan Paiton</span> &middot; Layanan
                    informasi arsip pernikahan, wakaf, masjid, dan majelis taklim.</p>
                <p>Informasi di situs ini bukan pengganti buku nikah, akta, atau dokumen resmi lainnya.</p>
            </div>
        </div>
    </footer>
</body>

</html>
