@php
    $labelPeran = $user->labelPeran();
    $tungguUsername = $user->tungguGanti('username_diubah_pada');
    $tungguSandi = $user->tungguGanti('sandi_diubah_pada');
@endphp
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Profil Saya</h2>
    </x-slot>

    <div class="py-4 sm:py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="p-4 bg-green-100 text-green-800 rounded">{{ session('status') }}</div>
            @endif

            <div class="bg-white shadow-sm rounded-lg p-5 sm:p-6">
                <h3 class="font-semibold text-gray-900 mb-4">Informasi akun</h3>

                <dl class="mb-6 divide-y divide-gray-100">
                    <x-baris label="Email (untuk login)" :nilai="$user->email" />
                    <x-baris label="Peran" :nilai="$labelPeran" />
                    <x-baris label="KUA" :nilai="$user->kua->nama ?? 'Semua KUA'" />
                    <x-baris label="Login terakhir" :nilai="$user->terakhir_login ? $user->terakhir_login->format('d/m/Y H:i') : null" />
                </dl>
                <p class="mb-6 text-xs text-gray-500">Email, peran, dan KUA tidak dapat diubah sendiri. Hubungi Kepala KUA bila perlu diubah.</p>

                <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
                    @csrf
                    @method('PATCH')

                    <x-isian name="name" label="Nama lengkap" :wajib="true" :value="$user->name" />
                    <x-isian name="no_hp" label="Nomor HP (opsional)" :value="$user->no_hp" />

                    <x-primary-button>Simpan profil</x-primary-button>
                </form>
            </div>

            <div class="bg-white shadow-sm rounded-lg p-5 sm:p-6">
                <h3 class="font-semibold text-gray-900 mb-1">Ganti username</h3>
                <p class="mb-4 text-xs text-gray-500">
                    4-30 karakter: huruf, angka, titik, atau garis bawah, tanpa spasi. Setelah diganti, baru bisa diganti lagi 7 hari kemudian.
                </p>

                @if ($tungguUsername)
                    <p class="text-sm text-gray-700">Username Anda: <strong class="font-mono">{{ $user->username }}</strong></p>
                    <p class="mt-2 rounded-md bg-amber-50 p-3 text-sm text-amber-800">
                        Bisa diganti lagi pada {{ $tungguUsername->format('d/m/Y H:i') }}.
                    </p>
                @else
                    <form method="POST" action="{{ route('profil.username') }}" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <x-isian name="username" label="Username" :wajib="true" :value="$user->username" autocapitalize="none" />

                        <x-primary-button>Ganti username</x-primary-button>
                    </form>
                @endif
            </div>

            <div class="bg-white shadow-sm rounded-lg p-5 sm:p-6">
                <h3 class="font-semibold text-gray-900 mb-1">Ganti kata sandi</h3>
                <p class="mb-4 text-xs text-gray-500">
                    Minimal 8 karakter, mengandung huruf dan angka. Perangkat lain yang sedang login akan keluar otomatis. Setelah diganti, baru bisa diganti lagi 7 hari kemudian.
                </p>

                @if ($tungguSandi)
                    <p class="rounded-md bg-amber-50 p-3 text-sm text-amber-800">
                        Kata sandi bisa diganti lagi pada {{ $tungguSandi->format('d/m/Y H:i') }}. Bila perlu segera, hubungi Kepala KUA untuk mengatur ulang.
                    </p>
                @else
                <form method="POST" action="{{ route('profil.sandi') }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <x-isian name="current_password" label="Kata sandi saat ini" type="password" autocomplete="current-password" />
                    <x-isian name="password" label="Kata sandi baru" type="password" autocomplete="new-password" />
                    <x-isian name="password_confirmation" label="Ulangi kata sandi baru" type="password" autocomplete="new-password" />

                    <x-primary-button>Ganti kata sandi</x-primary-button>
                </form>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
