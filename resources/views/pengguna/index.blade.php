@php
    $labelPeran = ['petugas' => 'Petugas', 'kepala_kua' => 'Kepala KUA', 'admin_kabupaten' => 'Admin Kabupaten'];
@endphp
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kelola Pengguna</h2>
            <a href="{{ route('pengguna.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                Tambah akun
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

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
                <input type="text" name="q" value="{{ $cari }}" placeholder="Cari nama atau email"
                       class="w-full sm:w-80 rounded-md border-gray-300 shadow-sm text-sm">
                <button class="px-4 py-2 bg-white border border-gray-300 rounded-md text-sm hover:bg-gray-50">Cari</button>
            </form>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Nama</th>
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
                                <td class="px-4 py-3">{{ $u->email }}</td>
                                <td class="px-4 py-3">{{ $labelPeran[$u->role] ?? $u->role }}</td>
                                <td class="px-4 py-3">{{ $u->kua->nama ?? '-' }}</td>
                                <td class="px-4 py-3">
                                    @if ($u->is_active)
                                        <span class="px-2 py-1 rounded bg-green-100 text-green-800 text-xs">Aktif</span>
                                    @else
                                        <span class="px-2 py-1 rounded bg-red-100 text-red-800 text-xs">Nonaktif</span>
                                    @endif
                                    @if ($u->harus_ganti_sandi)
                                        <span class="ml-1 px-2 py-1 rounded bg-yellow-100 text-yellow-800 text-xs">Belum ganti sandi</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">{{ $u->terakhir_login ? $u->terakhir_login->format('d/m/Y H:i') : 'Belum pernah' }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap gap-3 items-center">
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
                                <td colspan="7" class="px-4 py-8 text-center text-gray-500">Belum ada akun.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $pengguna->links() }}
        </div>
    </div>
</x-app-layout>
