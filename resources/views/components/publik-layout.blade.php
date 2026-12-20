@props(['judul' => 'Arsip KUA'])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $judul }} | Arsip KUA</title>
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
    @endphp

    <header x-data="{ menu: false }" class="sticky top-0 z-40 bg-[#F6F1E7] border-b-[3px] border-double border-[#0F3D2E]/50">
        <div class="max-w-6xl mx-auto px-4">
            <div class="flex h-16 items-center justify-between">
                <a href="{{ route('beranda') }}" class="flex items-center gap-3">
                    <span class="flex h-9 w-9 items-center justify-center rounded-full border-2 border-[#0F3D2E] text-[#0F3D2E]">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5" aria-hidden="true">
                            <path d="M4 20h16M6 20v-6a6 6 0 0 1 12 0v6M12 4v4M10.5 5.5h3" />
                        </svg>
                    </span>
                    <span class="leading-tight">
                        <span class="font-judul block text-lg font-bold text-[#0F3D2E]">Arsip KUA</span>
                        <span class="block text-[11px] text-gray-600">Sistem Kearsipan KUA</span>
                    </span>
                </a>

                <nav class="hidden md:flex items-center gap-1 text-sm">
                    @foreach ($menu as [$teks, $url, $aktif])
                        <a href="{{ $url }}"
                           class="px-3 py-2 transition {{ $aktif ? 'font-semibold text-[#0F3D2E] underline decoration-2 underline-offset-[10px]' : 'font-medium text-[#0F3D2E]/70 hover:text-[#0F3D2E]' }}">
                            {{ $teks }}
                        </a>
                    @endforeach

                    @auth
                        <a href="{{ route('dashboard') }}" class="ml-3 rounded-md bg-[#0F3D2E] px-4 py-2 font-semibold text-white transition hover:bg-[#1B6B4A]">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="ml-3 rounded-md bg-[#0F3D2E] px-4 py-2 font-semibold text-white transition hover:bg-[#1B6B4A]">Login petugas</a>
                    @endauth
                </nav>

                <button @click="menu = !menu" type="button" class="md:hidden rounded-md p-2 text-[#0F3D2E] hover:bg-[#0F3D2E]/10" aria-label="Menu" :aria-expanded="menu">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path x-show="!menu" stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5" />
                        <path x-show="menu" x-cloak stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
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
            @auth
                <a href="{{ route('dashboard') }}" class="mt-3 block rounded-md bg-[#0F3D2E] px-3 py-2.5 text-center text-sm font-semibold text-white">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="mt-3 block rounded-md bg-[#0F3D2E] px-3 py-2.5 text-center text-sm font-semibold text-white">Login petugas</a>
            @endauth
        </div>
    </header>

    <main class="flex-1">
        {{ $slot }}
    </main>

    <footer class="border-t-[3px] border-double border-[#0F3D2E]/50 bg-[#EFE8D8]">
        <div class="max-w-6xl mx-auto px-4 py-6 flex flex-col gap-2 text-xs text-gray-600 sm:flex-row sm:items-center sm:justify-between">
            <p><span class="font-judul font-bold text-[#0F3D2E]">Arsip KUA</span> &middot; Sistem kearsipan nikah, wakaf, masjid, dan majelis taklim.</p>
            <p>Informasi di situs ini bukan pengganti buku nikah, akta, atau dokumen resmi lainnya.</p>
        </div>
    </footer>
</body>
</html>
