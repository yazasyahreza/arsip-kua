<div class="bg-white shadow-sm rounded-lg p-5 sm:p-6">
    <h3 class="font-semibold text-gray-900 mb-4">Data wakaf</h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <x-isian name="wakaf.no_aiw" label="Nomor AIW (Akta Ikrar Wakaf)" :value="data_get($data, 'wakaf.no_aiw')" />
        <x-isian name="wakaf.tgl_ikrar" label="Tanggal ikrar" type="date" :value="data_get($data, 'wakaf.tgl_ikrar')" />
        <x-isian name="wakaf.jenis_harta" label="Jenis harta" :value="data_get($data, 'wakaf.jenis_harta')" placeholder="Tanah / bangunan / lainnya" />
        <x-isian name="wakaf.luas_m2" label="Luas (m2)" type="number" step="0.01" min="0" :value="data_get($data, 'wakaf.luas_m2')" />
        <x-isian name="wakaf.peruntukan" label="Peruntukan" :value="data_get($data, 'wakaf.peruntukan')" placeholder="Masjid / musala / makam / sekolah" />
        <x-isian name="wakaf.desa" label="Desa" :value="data_get($data, 'wakaf.desa')" />
        <x-isian name="wakaf.alamat_objek" label="Alamat objek wakaf" :value="data_get($data, 'wakaf.alamat_objek')" class="sm:col-span-2" />
        <x-isian name="wakaf.no_sertifikat" label="Nomor sertifikat (opsional)" :value="data_get($data, 'wakaf.no_sertifikat')" class="sm:col-span-2" />
    </div>
</div>

@foreach (['wakif' => 'Wakif (pemberi wakaf)', 'nazhir' => 'Nazhir (pengelola wakaf)'] as $peran => $judulBagian)
    <div class="bg-white shadow-sm rounded-lg p-5 sm:p-6">
        <h3 class="font-semibold text-gray-900 mb-4">{{ $judulBagian }}</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <x-isian :name="$peran . '.nama'" label="Nama" :wajib="$peran === 'wakif'" :value="data_get($data, $peran . '.nama')" />
            <x-pilihan :name="$peran . '.jenis'" label="Jenis" :opsi="['perorangan' => 'Perorangan', 'organisasi' => 'Organisasi']" :value="data_get($data, $peran . '.jenis', 'perorangan')" />
            <x-isian :name="$peran . '.alamat'" label="Alamat" :value="data_get($data, $peran . '.alamat')" class="sm:col-span-2" />
        </div>
    </div>
@endforeach
