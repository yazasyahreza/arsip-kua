<div class="bg-white shadow-sm rounded-lg p-5 sm:p-6">
    <h3 class="font-semibold text-gray-900 mb-4">Data masjid atau musala</h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <x-isian name="masjid.nama" label="Nama" :wajib="true" :value="data_get($data, 'masjid.nama')" />
        <x-pilihan name="masjid.jenis" label="Jenis" :wajib="true" :opsi="['masjid' => 'Masjid', 'musala' => 'Musala']" :value="data_get($data, 'masjid.jenis', 'masjid')" />
        <x-isian name="masjid.desa" label="Desa" :value="data_get($data, 'masjid.desa')" />
        <x-isian name="masjid.tahun_berdiri" label="Tahun berdiri" type="number" min="1000" max="2100" :value="data_get($data, 'masjid.tahun_berdiri')" />
        <x-isian name="masjid.daya_tampung" label="Daya tampung (orang)" type="number" min="0" :value="data_get($data, 'masjid.daya_tampung')" />
        <x-pilihan name="masjid.status_tanah" label="Status tanah" kosong="Pilih"
                   :opsi="['wakaf' => 'Wakaf', 'hak_milik' => 'Hak milik', 'sewa' => 'Sewa', 'lainnya' => 'Lainnya']" :value="data_get($data, 'masjid.status_tanah')" />
        <x-isian name="masjid.alamat" label="Alamat" :value="data_get($data, 'masjid.alamat')" class="sm:col-span-2" />
    </div>
</div>
@include('arsip.form._pengurus')
