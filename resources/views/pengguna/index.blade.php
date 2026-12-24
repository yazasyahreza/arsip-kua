<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h2 class="min-w-0 font-semibold text-xl text-gray-800 leading-tight">Kelola Pengguna</h2>
            <a href="{{ route('pengguna.create') }}" aria-label="Tambah akun"
               class="inline-flex shrink-0 items-center gap-1.5 whitespace-nowrap rounded-lg bg-[#0F3D2E] px-3 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-900 sm:px-4">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                <span>Tambah<span class="hidden sm:inline"> akun</span></span>
            </a>
        </div>
    </x-slot>

    <div class="py-4 sm:py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4 sm:space-y-6">

            @if (session('status'))
                <div class="p-4 bg-green-100 text-green-800 rounded">{{ session('status') }}</div>
            @endif

            @if (session('sandi_baru'))
                @php $s = session('sandi_baru'); @endphp
                <div class="p-5 bg-yellow-50 border border-yellow-300 rounded">
                    <p class="font-semibold text-yellow-900">
                        Akun {{ $s['nama'] }} {{ $s['jenis'] }}. Berikan data masuk ini kepada yang bersangkutan.
                    </p>
                    <dl class="mt-3 text-sm text-gray-800 grid grid-cols-[8rem_1fr] gap-y-1">
                        <dt>Username</dt><dd class="font-mono">{{ $s['username'] }}</dd>
                        <dt>Email</dt><dd class="font-mono">{{ $s['email'] }}</dd>
                        <dt>Kata sandi sementara</dt><dd class="font-mono text-base font-bold">{{ $s['sandi'] }}</dd>
                    </dl>
                    <p class="mt-3 text-xs text-yellow-800">
                        Kata sandi ini hanya tampil sekali dan tidak bisa dilihat lagi. Pengguna wajib menggantinya saat login pertama.
                        Jika hilang, gunakan tombol "Reset sandi".
                    </p>
                </div>
            @endif

            <form method="GET" action="{{ route('pengguna.index') }}" class="flex gap-2">
                <input type="text" name="q" value="{{ $cari }}" placeholder="Cari nama, username, atau email"
                       class="min-w-0 flex-1 sm:flex-none sm:w-80 rounded-md border-gray-300 shadow-sm text-sm">
                <button class="px-4 py-2 bg-white border border-gray-300 rounded-md text-sm hover:bg-gray-50">Cari</button>
            </form>

            <div class="bg-white shadow-sm rounded-lg overflow-x-auto">
                <table class="min-w-full whitespace-nowrap text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Nama</th>
                            <th class="px-4 py-3">Username</th>
                            <th class="px-4 py-3">Email</th>
                            <th class="px-4 py-3">Peran</th>
                            <th class="px-4 py-3">KUA</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Login terakhir</th>
                            <th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($pengguna as $u)
                            <tr>
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $u->name }}</td>
                                <td class="px-4 py-3 font-mono">{{ $u->username }}</td>
                                <td class="px-4 py-3">{{ $u->email }}</td>
                                <td class="px-4 py-3">{{ $u->labelPeran() }}</td>
                                <td class="px-4 py-3">{{ $u->kua->nama ?? '-' }}</td>
                                <td class="px-4 py-3">
                                    {{-- Badge disusun ke bawah agar lebarnya tetap rapi --}}
                                    <div class="flex flex-col items-start gap-1">
                                        <span class="rounded-full px-2.5 py-0.5 text-xs font-medium {{ $u->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                        @if ($u->harus_ganti_sandi)
                                            <span class="rounded-full bg-yellow-100 px-2.5 py-0.5 text-xs font-medium text-yellow-800">Belum ganti sandi</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-4 py-3">{{ $u->terakhir_login ? $u->terakhir_login->format('d/m/Y H:i') : 'Belum pernah' }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <a href="{{ route('pengguna.edit', $u->id) }}" class="text-indigo-700 underline">Ubah</a>

                                        <form method="POST" action="{{ route('pengguna.reset', $u->id) }}"
                                              onsubmit="return confirm('Reset kata sandi {{ e($u->name) }}? Pengguna akan keluar dari semua perangkat.')">
                                            @csrf
                                            <button class="text-indigo-700 underline">Reset sandi</button>
                                        </form>

                                        <form method="POST" action="{{ route('pengguna.aktif', $u->id) }}"
                                              onsubmit="return confirm('{{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan kembali' }} akun {{ e($u->name) }}?')">
                                            @csrf
                                            <button class="underline {{ $u->is_active ? 'text-red-700' : 'text-green-700' }}">
                                                {{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-8 text-center text-gray-500">Belum ada akun.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $pengguna->links() }}
        </div>
    </div>
</x-app-layout>
