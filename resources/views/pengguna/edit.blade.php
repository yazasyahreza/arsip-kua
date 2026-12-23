<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Ubah Akun</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('pengguna.update', $target->id) }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label for="name" value="Nama lengkap" />
                        <x-text-input id="name" name="name" type="text" class="block mt-1 w-full" :value="old('name', $target->name)" required autofocus />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="email" value="Email (dipakai untuk login)" />
                        <x-text-input id="email" name="email" type="email" class="block mt-1 w-full" :value="old('email', $target->email)" required />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="no_hp" value="Nomor HP (opsional)" />
                        <x-text-input id="no_hp" name="no_hp" type="text" class="block mt-1 w-full" :value="old('no_hp', $target->no_hp)" />
                        <x-input-error :messages="$errors->get('no_hp')" class="mt-2" />
                    </div>

                    @if ($target->isPetugas())
                        <div>
                        <x-input-label for="bidang" value="Bidang tugas" />
                        <select id="bidang" name="bidang" required class="block mt-1 w-full rounded-md border-gray-300 shadow-sm">
                            <option value="">Pilih bidang tugas</option>
                            @foreach (\App\Support\Kategori::semua() as $slug => $info)
                                <option value="{{ $slug }}" @selected(old('bidang', $target->bidang) === $slug)>{{ $info['nama'] }}</option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-xs text-gray-500">Petugas hanya bisa melihat dan mengolah arsip pada bidang ini.</p>
                        <x-input-error :messages="$errors->get('bidang')" class="mt-2" />
                        </div>
                    @endif

                    <p class="text-sm text-gray-500">
                        Peran dan KUA tidak bisa diubah di sini. Untuk pindah peran atau KUA, nonaktifkan akun ini lalu buat akun baru.
                    </p>

                    <div class="flex items-center justify-between pt-2">
                        <a href="{{ route('pengguna.index') }}" class="text-sm text-gray-600 underline">Batal</a>
                        <x-primary-button>Simpan perubahan</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
