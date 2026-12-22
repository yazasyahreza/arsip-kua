<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="robots" content="noindex, nofollow">

        <title>{{ config('app.name', 'Arsip KUA') }}</title>

        @include('components.gaya-tema')
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased text-gray-900">
        <div class="min-h-screen flex">

            {{-- Panel kiri: identitas (hanya layar lebar), berlatar garis buku register --}}
            <div class="hidden lg:flex lg:w-1/2 flex-col justify-between bg-[#0F3D2E] garis-register p-12 text-white">
                <a href="{{ route('beranda') }}" class="flex items-center gap-3">
                    <x-lambang class="h-11 w-11" />
                    <span class="font-judul text-xl font-bold">Arsip KUA Paiton</span>
                </a>

                <div>
                    <p class="flex items-center gap-3 text-xs font-bold uppercase tracking-[0.2em] text-amber-300">
                        <span class="h-px w-8 bg-amber-300"></span> Sistem kearsipan
                    </p>
                    <h1 class="font-judul mt-4 text-4xl font-bold leading-tight">Setiap arsip punya tempatnya.</h1>
                    <p class="mt-5 max-w-md leading-relaxed text-emerald-50/85">
                        Nikah, wakaf, masjid, dan majelis taklim tercatat dalam satu sistem, lengkap dengan lokasi
                        penyimpanannya di rak.
                    </p>
                </div>

                <p class="text-xs text-emerald-100/60">Khusus petugas dan Kepala KUA. Akun dibuat oleh Kepala KUA.</p>
            </div>

            {{-- Panel kanan: formulir --}}
            <div class="flex w-full lg:w-1/2 items-center justify-center bg-[#F1F5F3] px-6 py-12">
                <div class="w-full max-w-md">
                    <a href="{{ route('beranda') }}" class="mb-8 flex items-center justify-center gap-3 lg:hidden">
                        <x-lambang />
                        <span class="text-lg font-bold text-[#0F3D2E]">Arsip KUA</span>
                    </a>

                    <div class="rounded-2xl bg-white p-8 shadow-xl ring-1 ring-emerald-900/5">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
