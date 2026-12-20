<x-guest-layout>
    <h2 class="text-2xl font-extrabold text-[#0F3D2E]">Ganti kata sandi</h2>
    <p class="mt-1 mb-6 text-sm text-gray-500">
        Ini login pertama Anda. Demi keamanan, ganti kata sandi sementara dengan kata sandi baru
        (minimal 8 karakter, mengandung huruf dan angka).
    </p>

    <form method="POST" action="{{ route('sandi.paksa.simpan') }}">
        @csrf

        <div>
            <x-input-label for="current_password" value="Kata sandi sementara" />
            <x-text-input id="current_password" class="block mt-1 w-full" type="password" name="current_password" required autofocus autocomplete="current-password" />
            <x-input-error :messages="$errors->get('current_password')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" value="Kata sandi baru" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password_confirmation" value="Ulangi kata sandi baru" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
        </div>

        <div class="mt-6">
            <x-primary-button class="w-full py-3">Simpan kata sandi</x-primary-button>
        </div>

        <div class="mt-4 text-center">
            <button type="submit" form="form-keluar" class="text-sm text-gray-500 hover:text-gray-800 underline">Keluar</button>
        </div>
    </form>

    <form id="form-keluar" method="POST" action="{{ route('logout') }}" class="hidden">
        @csrf
    </form>
</x-guest-layout>
