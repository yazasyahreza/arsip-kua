<x-guest-layout>
    <h2 class="text-2xl font-extrabold text-[#0F3D2E]">Masuk</h2>
    <p class="mt-1 mb-6 text-sm text-gray-500">Gunakan akun petugas atau Kepala KUA.</p>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" value="Kata sandi" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-6">
            <x-primary-button class="w-full py-3">Masuk</x-primary-button>
        </div>

        <div class="mt-6 flex items-center justify-between text-sm">
            <a class="text-emerald-700 hover:text-emerald-900 underline" href="{{ route('beranda') }}">Kembali ke pencarian</a>
        </div>
        <p class="mt-4 text-xs text-gray-500">Lupa kata sandi? Hubungi Kepala KUA untuk mengaturnya ulang.</p>
    </form>
</x-guest-layout>
