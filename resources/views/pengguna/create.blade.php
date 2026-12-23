<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tambah Akun</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('pengguna.store') }}" class="space-y-4">
                    @csrf

                    <div>
                        <x-input-label for="name" value="Nama lengkap" />
                        <x-text-input id="name" name="name" type="text" class="block mt-1 w-full" :value="old('name')" required autofocus />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="email" value="Email (dipakai untuk login)" />
                        <x-text-input id="email" name="email" type="email" class="block mt-1 w-full" :value="old('email')" required />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="no_hp" value="Nomor HP (opsional)" />
                        <x-text-input id="no_hp" name="no_hp" type="text" class="block mt-1 w-full" :value="old('no_hp')" />
                        <x-input-error :messages="$errors->get('no_hp')" class="mt-2" />
                    </div>

                    @if ($adalahAdmin)
                        <div>
                            <x-input-label for="kua_id" value="KUA" />
                            <select id="kua_id" name="kua_id" required class="block mt-1 w-full rounded-md border-gray-300 shadow-sm">
                                <option value="">Pilih KUA</option>
                                @foreach ($daftarKua as $kua)
                                    <option value="{{ $kua->id }}" @selected(old('kua_id') == $kua->id)>{{ $kua->nama }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('kua_id')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="role" value="Peran" />
                            <select id="role" name="role" required class="block mt-1 w-full rounded-md border-gray-300 shadow-sm">
                                <option value="petugas" @selected(old('role', 'petugas') === 'petugas')>Petugas</option>
                                <option value="kepala_kua" @selected(old('role') === 'kepala_kua')>Kepala KUA</option>
                            </select>
                            <x-input-error :messages="$errors->get('role')" class="mt-2" />
                        </div>
                    @else
                        <p class="text-sm text-gray-600">
                            Akun dibuat sebagai <strong>Petugas</strong> di <strong>{{ $kuaSaya->nama ?? '-' }}</strong>.
                        </p>
                    @endif

                    <div>
                        <x-input-label for="bidang" value="Bidang tugas (khusus petugas)" />
                        <select id="bidang" name="bidang" @required(! $adalahAdmin) class="block mt-1 w-full rounded-md border-gray-300 shadow-sm">
                            <option value="">Pilih bidang tugas</option>
                            @foreach (\App\Support\Kategori::semua() as $slug => $info)
                                <option value="{{ $slug }}" @selected(old('bidang') === $slug)>{{ $info['nama'] }}</option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-xs text-gray-500">Petugas hanya bisa melihat dan mengolah arsip pada bidang ini.</p>
                        <x-input-error :messages="$errors->get('bidang')" class="mt-2" />
                    </div>

                    <p class="text-sm text-gray-500">
                        Kata sandi sementara dibuat otomatis dan ditampilkan sekali setelah akun disimpan.
                    </p>

                    <div class="flex items-center justify-between pt-2">
                        <a href="{{ route('pengguna.index') }}" class="text-sm text-gray-600 underline">Batal</a>
                        <x-primary-button>Simpan akun</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
