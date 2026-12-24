<div class="bg-white shadow-sm rounded-lg p-5 sm:p-6">
    <h3 class="font-semibold text-gray-900 mb-4">Data nikah</h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <x-isian name="pernikahan.tgl_akad" label="Tanggal akad" type="date" :wajib="true" :value="data_get($data, 'pernikahan.tgl_akad')" />
        <x-pilihan name="pernikahan.tempat_akad" label="Tempat nikah" kosong="Pilih" :wajib="true"
                   :opsi="['KT' => 'KT (di kantor)', 'BD' => 'BD (di luar kantor)']" :value="data_get($data, 'pernikahan.tempat_akad')" />
        <x-isian name="suami.nama" label="Nama calon suami" :wajib="true" :value="data_get($data, 'suami.nama')" />
        <x-isian name="istri.nama" label="Nama calon istri" :wajib="true" :value="data_get($data, 'istri.nama')" />
        <x-isian name="wali.nama" label="Nama wali" :wajib="true" :value="data_get($data, 'wali.nama')" class="sm:col-span-2" />
    </div>
</div>
