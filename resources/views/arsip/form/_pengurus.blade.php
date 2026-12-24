<div class="bg-white shadow-sm rounded-lg p-5 sm:p-6">
    <h3 class="font-semibold text-gray-900 mb-1">Pengurus</h3>
    <p class="mb-4 text-xs text-gray-500">Baris yang namanya kosong diabaikan. Pengurus bersifat opsional.</p>
    <div class="space-y-3">
        @for ($i = 0; $i < max(5, count($data['pengurus'] ?? [])); $i++)
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <x-isian :name="'pengurus.' . $i . '.nama'" label="Nama" :value="data_get($data, 'pengurus.' . $i . '.nama')" />
                <x-isian :name="'pengurus.' . $i . '.jabatan'" label="Jabatan" :value="data_get($data, 'pengurus.' . $i . '.jabatan')" />
                <x-isian :name="'pengurus.' . $i . '.no_hp'" label="Nomor HP" :value="data_get($data, 'pengurus.' . $i . '.no_hp')" />
            </div>
        @endfor
    </div>
</div>
