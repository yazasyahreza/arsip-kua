@php
    $u = auth()->user();
    $labelPeran = $u->labelPeran();
    $inisial = mb_strtoupper(mb_substr($u->name, 0, 1));

    $menu = [
        ['Dashboard', route('dashboard'), request()->routeIs('dashboard')],
        ['Arsip', route('arsip.index'), request()->routeIs('arsip.*')],
    ];
    // Selain petugas, menu Arsip berupa pilihan per jenis arsip
    $menuArsip = [];
    if (! $u->isPetugas()) {
        $aktifArsip = request()->route('kategori') ?? request()->query('kategori', 'nikah');
        foreach (\App\Support\Kategori::semua() as $slug => $info) {
            $menuArsip[] = [
                'Arsip ' . $info['nama'],
                route('arsip.index', ['kategori' => $slug]),
                request()->routeIs('arsip.*') && $aktifArsip === $slug,
            ];
        }
    }
    if ($u->bisaMengelolaAkun()) {
        $menu[] = ['Pengguna', route('pengguna.index'), request()->routeIs('pengguna.*')];
    }
@endphp

<nav x-data="{ menu: false }" class="sticky top-0 z-40 bg-[#0F3D2E] border-b-2 border-amber-400">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">

            <div class="flex items-center gap-8">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <x-lambang />
                    <span class="leading-tight">
                        <span class="block font-bold text-white">Arsip KUA</span>
                        <span class="block text-[11px] text-emerald-200/80">{{ $u->kua->nama ?? 'Semua KUA' }}</span>
                    </span>
                </a>

                <div class="hidden md:flex items-center gap-1">
                    @foreach ($menu as [$teks, $url, $aktif])
                        @if ($teks === 'Arsip' && $menuArsip)
                            <div class="relative" x-data="{ pilih: false }" @click.outside="pilih = false" @keydown.escape="pilih = false">
                                <button type="button" @click="pilih = !pilih" :aria-expanded="pilih"
                                        class="flex items-center gap-1 rounded-lg px-3 py-2 text-sm font-medium transition {{ $aktif ? 'bg-white/15 text-white' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
                                    {{ $teks }}
                                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.168l3.71-3.938a.75.75 0 1 1 1.08 1.04l-4.25 4.5a.75.75 0 0 1-1.08 0l-4.25-4.5a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                                <div x-show="pilih" x-cloak x-transition
                                     class="absolute left-0 mt-2 w-52 overflow-hidden rounded-xl bg-white py-1 shadow-lg ring-1 ring-black/5">
                                    @foreach ($menuArsip as [$namaArsip, $urlArsip, $arsipAktif])
                                        <a href="{{ $urlArsip }}"
                                           class="block px-4 py-2.5 text-sm hover:bg-emerald-50 {{ $arsipAktif ? 'bg-emerald-50 font-semibold text-emerald-800' : 'text-gray-700' }}">
                                            {{ $namaArsip }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <a href="{{ $url }}"
                               class="rounded-lg px-3 py-2 text-sm font-medium transition {{ $aktif ? 'bg-white/15 text-white' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
                                {{ $teks }}
                            </a>
                        @endif
                    @endforeach
                </div>
            </div>

            {{-- Menu akun (layar lebar) --}}
            <div class="hidden md:block relative" x-data="{ buka: false }" @click.outside="buka = false">
                <button @click="buka = !buka" type="button"
                        class="flex items-center gap-3 rounded-lg px-2 py-1.5 text-left transition hover:bg-white/10 focus:outline-none">
                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-amber-400 text-sm font-bold text-[#0F3D2E]">{{ $inisial }}</span>
                    <span class="leading-tight">
                        <span class="block text-sm font-semibold text-white">{{ $u->name }}</span>
                        <span class="block text-[11px] text-emerald-200/80">{{ $labelPeran }}</span>
                    </span>
                    <svg class="h-4 w-4 text-emerald-200" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.168l3.71-3.938a.75.75 0 1 1 1.08 1.04l-4.25 4.5a.75.75 0 0 1-1.08 0l-4.25-4.5a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd" />
                    </svg>
                </button>

                <div x-show="buka" x-cloak x-transition
                     class="absolute right-0 mt-2 w-60 overflow-hidden rounded-xl bg-white shadow-lg ring-1 ring-black/5">
                    <div class="border-b border-gray-100 px-4 py-3">
                        <p class="text-sm font-semibold text-gray-900">{{ $u->name }}</p>
                        <p class="truncate text-xs text-gray-500">{{ $u->email }}</p>
                    </div>
                    <a href="{{ route('profile.edit') }}" class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-emerald-50">Profil saya</a>
                    <form method="POST" action="{{ route('logout') }}" class="border-t border-gray-100">
                        @csrf
                        <button type="submit" class="block w-full px-4 py-2.5 text-left text-sm text-red-600 hover:bg-red-50">Keluar</button>
                    </form>
                </div>
            </div>

            {{-- Tombol menu (layar kecil) --}}
            <button @click="menu = !menu" type="button" class="md:hidden rounded-lg p-2 text-emerald-100 hover:bg-white/10" aria-label="Menu">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                    <path x-show="!menu" stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5" />
                    <path x-show="menu" x-cloak stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    {{-- Menu layar kecil --}}
    <div x-show="menu" x-cloak class="md:hidden border-t border-white/10 px-4 pb-4 pt-3 space-y-1">
        @foreach ($menu as [$teks, $url, $aktif])
            @if ($teks === 'Arsip' && $menuArsip)
                <div x-data="{ pilih: {{ $aktif ? 'true' : 'false' }} }">
                    <button type="button" @click="pilih = !pilih" :aria-expanded="pilih"
                            class="flex w-full items-center justify-between rounded-lg px-3 py-2 text-sm font-medium {{ $aktif ? 'bg-white/15 text-white' : 'text-emerald-100/80 hover:bg-white/10' }}">
                        {{ $teks }}
                        <svg class="h-4 w-4 transition" :class="pilih && 'rotate-180'" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.168l3.71-3.938a.75.75 0 1 1 1.08 1.04l-4.25 4.5a.75.75 0 0 1-1.08 0l-4.25-4.5a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd" />
                        </svg>
                    </button>
                    <div x-show="pilih" x-cloak class="ml-3 mt-1 space-y-1 border-l border-white/20 pl-3">
                        @foreach ($menuArsip as [$namaArsip, $urlArsip, $arsipAktif])
                            <a href="{{ $urlArsip }}"
                               class="block rounded-lg px-3 py-2 text-sm {{ $arsipAktif ? 'bg-white/15 font-semibold text-white' : 'text-emerald-100/80 hover:bg-white/10' }}">
                                {{ $namaArsip }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @else
                <a href="{{ $url }}"
                   class="block rounded-lg px-3 py-2 text-sm font-medium {{ $aktif ? 'bg-white/15 text-white' : 'text-emerald-100/80 hover:bg-white/10' }}">
                    {{ $teks }}
                </a>
            @endif
        @endforeach

        <div class="mt-3 border-t border-white/10 pt-3">
            <p class="px-3 text-sm font-semibold text-white">{{ $u->name }}</p>
            <p class="px-3 pb-2 text-xs text-emerald-200/80">{{ $labelPeran }}</p>
            <a href="{{ route('profile.edit') }}" class="block rounded-lg px-3 py-2 text-sm text-emerald-100/80 hover:bg-white/10">Profil saya</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="block w-full rounded-lg px-3 py-2 text-left text-sm text-red-300 hover:bg-white/10">Keluar</button>
            </form>
        </div>
    </div>
</nav>
