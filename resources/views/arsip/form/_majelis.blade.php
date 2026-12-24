<div class="bg-white shadow-sm rounded-lg p-5 sm:p-6">
    <h3 class="font-semibold text-gray-900 mb-4">Data majelis taklim</h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <x-isian name="majelis.nama" label="Nama majelis" :wajib="true" :value="data_get($data, 'majelis.nama')" class="sm:col-span-2" />
        <x-isian name="majelis.pengasuh" label="Pengasuh" :value="data_get($data, 'majelis.pengasuh')" />
        <x-isian name="majelis.desa" label="Desa" :value="data_get($data, 'majelis.desa')" />
        <x-isian name="majelis.tahun_berdiri" label="Tahun berdiri" type="number" min="1000" max="2100" :value="data_get($data, 'majelis.tahun_berdiri')" />
        <x-isian name="majelis.jumlah_jamaah" label="Jumlah jamaah" type="number" min="0" :value="data_get($data, 'majelis.jumlah_jamaah')" />
        <x-isian name="majelis.jadwal_kegiatan" label="Jadwal kegiatan (opsional)" :value="data_get($data, 'majelis.jadwal_kegiatan')" placeholder="Contoh: Kamis malam" class="sm:col-span-2" />
        <x-isian name="majelis.alamat" label="Alamat" :value="data_get($data, 'majelis.alamat')" class="sm:col-span-2" />
    </div>
</div>
@include('arsip.form._pengurus')
