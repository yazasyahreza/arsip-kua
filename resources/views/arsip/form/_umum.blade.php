<div class="bg-white shadow-sm rounded-lg p-5 sm:p-6">
    <h3 class="font-semibold text-gray-900 mb-4">Penyimpanan arsip</h3>

    <p class="mb-4 text-xs text-gray-600 bg-gray-50 rounded p-2">
        Kolom bertanda <span class="text-red-600">*</span> wajib diisi. Kolom lain boleh dikosongkan bila datanya memang
        tidak ada, dan bisa dilengkapi kemudian lewat menu Ubah.
    </p>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <x-isian name="lokasi_penyimpanan" label="Lokasi penyimpanan" :wajib="true"
                 :value="data_get($data, 'lokasi_penyimpanan')" placeholder="Contoh: Rak 1 - Baris 3 - Kolom 4" class="sm:col-span-2" />
        <x-isian name="catatan_lokasi" label="Catatan lokasi (opsional)" :value="data_get($data, 'catatan_lokasi')"
                 placeholder="Contoh: map warna biru, urutan kedua" class="sm:col-span-2" />
        <x-isian name="nomor_arsip" label="Nomor arsip (opsional)" :value="data_get($data, 'nomor_arsip')"
                 bantuan="Kosongkan agar dibuat otomatis, atau isi sesuai nomor di buku register." />

        @if ($kategori !== 'nikah')
        <div class="flex items-end pb-2">
            <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                <input type="checkbox" name="tampil_publik" value="1" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                       @checked(old('tampil_publik', data_get($data, 'tampil_publik', true)))>
                Boleh tampil di pencarian publik
            </label>
        </div>
        @endif
    </div>
</div>
