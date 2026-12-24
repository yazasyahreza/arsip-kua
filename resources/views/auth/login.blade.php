<x-guest-layout>
    <h2 class="text-2xl font-extrabold text-[#0F3D2E]">Masuk</h2>
    <p class="mt-1 mb-6 text-sm text-gray-500">Gunakan akun petugas atau Kepala KUA.</p>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <x-input-label for="login" value="Username atau email" />
            <x-text-input id="login" class="block mt-1 w-full" type="text" name="login" :value="old('login')" required autofocus autocomplete="username" autocapitalize="none" />
            <x-input-error :messages="$errors->get('login')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" value="Kata sandi" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-6">
            <x-primary-button class="w-full py-3">Masuk</x-primary-button>
        </div>

        <p class="mt-4 text-xs text-gray-500">Lupa kata sandi? Hubungi Kepala KUA untuk mengaturnya ulang.</p>
    </form>
</x-guest-layout>
