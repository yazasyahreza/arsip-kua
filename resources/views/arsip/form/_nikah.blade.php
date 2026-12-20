<div class="bg-white shadow-sm sm:rounded-lg p-6">
    <h3 class="font-semibold text-gray-900 mb-4">Akad nikah</h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <x-isian name="pernikahan.tgl_akad" label="Tanggal akad" type="date" :wajib="true" :value="data_get($data, 'pernikahan.tgl_akad')" />
        <x-pilihan name="pernikahan.tempat_akad" label="Tempat nikah" kosong="Pilih"
                   :opsi="['KT' => 'KT (di kantor)', 'BD' => 'BD (di luar kantor)']" :value="data_get($data, 'pernikahan.tempat_akad')" />
        <x-isian name="pernikahan.no_akta" label="Nomor akta" :value="data_get($data, 'pernikahan.no_akta')" />
        <x-isian name="pernikahan.tgl_pencatatan" label="Tanggal pencatatan" type="date" :value="data_get($data, 'pernikahan.tgl_pencatatan')" />
        <x-isian name="pernikahan.nama_penghulu" label="Nama penghulu" :value="data_get($data, 'pernikahan.nama_penghulu')" class="sm:col-span-2" />
    </div>
</div>

@foreach (['suami' => 'Calon suami', 'istri' => 'Calon istri'] as $peran => $judulBagian)
    <div class="bg-white shadow-sm sm:rounded-lg p-6">
        <h3 class="font-semibold text-gray-900 mb-4">{{ $judulBagian }}</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <x-isian :name="$peran . '.nama'" label="Nama lengkap" :wajib="true" :value="data_get($data, $peran . '.nama')" />
            <x-isian :name="$peran . '.nik'" label="NIK" :value="data_get($data, $peran . '.nik')" maxlength="20" inputmode="numeric" placeholder="16 digit" />
            <x-isian :name="$peran . '.tempat_lahir'" label="Tempat lahir" :value="data_get($data, $peran . '.tempat_lahir')" />
            <x-isian :name="$peran . '.tgl_lahir'" label="Tanggal lahir" type="date" :value="data_get($data, $peran . '.tgl_lahir')" />
            <x-isian :name="$peran . '.pendidikan'" label="Pendidikan" :value="data_get($data, $peran . '.pendidikan')" placeholder="SD / SMP / SMA / S1" />
            <x-isian :name="$peran . '.desa'" label="Desa" :value="data_get($data, $peran . '.desa')" />
            <x-isian :name="$peran . '.alamat'" label="Alamat" :value="data_get($data, $peran . '.alamat')" class="sm:col-span-2" />
            <x-isian :name="$peran . '.no_seri_buku'" label="Nomor seri buku nikah" :value="data_get($data, $peran . '.no_seri_buku')" placeholder="Contoh: JT 114372930" />
        </div>
    </div>
@endforeach

<div class="bg-white shadow-sm sm:rounded-lg p-6">
    <h3 class="font-semibold text-gray-900 mb-4">Wali nikah</h3>
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <x-isian name="wali.nama" label="Nama wali" :value="data_get($data, 'wali.nama')" />
        <x-isian name="wali.hubungan" label="Hubungan" :value="data_get($data, 'wali.hubungan')" placeholder="Contoh: ayah kandung" />
        <x-pilihan name="wali.jenis_wali" label="Jenis wali" :opsi="['nasab' => 'Wali nasab', 'hakim' => 'Wali hakim']" :value="data_get($data, 'wali.jenis_wali', 'nasab')" />
    </div>
</div>
