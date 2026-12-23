<?php

namespace App\Http\Requests;

use App\Models\CalonPengantin;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi tambah dan ubah arsip untuk keempat kategori.
 *
 * ATURAN WAJIB ISI (sama untuk arsip baru dan arsip lama):
 *   - 'required' langsung : wajib diisi (lokasi, nama, tanggal akad untuk nikah, dan sejenisnya).
 *   - $w                  : opsional (boleh dikosongkan, dilengkapi nanti).
 * Untuk MEMBUAT SUATU KOLOM WAJIB, ganti $w pada kolom itu dengan 'required'.
 * Untuk MEMBUATNYA OPSIONAL, ganti 'required' dengan $w.
 */
class SimpanArsipRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user !== null
            && $user->bisaMengelolaArsip()
            && $user->bolehKategori((string) $this->route('kategori'));
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['tampil_publik' => $this->boolean('tampil_publik')]);

        // NIK: buang spasi dan tanda baca
        foreach (['suami', 'istri'] as $peran) {
            if ($this->filled("{$peran}.nik")) {
                $this->merge([$peran => array_merge(
                    (array) $this->input($peran, []),
                    ['nik' => preg_replace('/\D/', '', (string) $this->input("{$peran}.nik"))]
                )]);
            }
        }
    }

    public function rules(): array
    {
        $kategori = $this->route('kategori');
        $arsipId = $this->route('arsip') ? (int) $this->route('arsip') : null;
        $kuaId = $this->user()->kua_id;

        $w = 'nullable'; // kolom opsional

        $rules = [
            'nomor_arsip' => ['nullable', 'string', 'max:50',
                Rule::unique('arsip', 'nomor_arsip')->where('kua_id', $kuaId)->ignore($arsipId)],
            'lokasi_penyimpanan' => ['required', 'string', 'max:255'],
            'catatan_lokasi' => ['nullable', 'string', 'max:1000'],
            'tampil_publik' => ['boolean'],
        ];

        return $rules + match ($kategori) {
            'nikah' => $this->aturanNikah($w, $arsipId),
            'wakaf' => $this->aturanWakaf($w, $arsipId),
            'masjid' => $this->aturanMasjid($w),
            'majelis' => $this->aturanMajelis($w),
            default => [],
        };
    }

    private function aturanNikah(string $w, ?int $arsipId): array
    {
        $rules = [
            'pernikahan.no_akta' => [$w, 'string', 'max:50',
                Rule::unique('pernikahan', 'no_akta')->ignore($arsipId, 'arsip_id')],
            'pernikahan.tgl_akad' => ['required', 'date'],
            'pernikahan.tempat_akad' => [$w, Rule::in(['KT', 'BD'])],
            'pernikahan.tgl_pencatatan' => [$w, 'date'],
            'pernikahan.nama_penghulu' => [$w, 'string', 'max:255'],
            'wali.nama' => [$w, 'string', 'max:255'],
            'wali.hubungan' => [$w, 'string', 'max:50'],
            'wali.jenis_wali' => [$w, Rule::in(['nasab', 'hakim'])],
        ];

        foreach (['suami', 'istri'] as $p) {
            $rules["{$p}.nama"] = ['required', 'string', 'max:255'];
            $rules["{$p}.nik"] = [$w, 'regex:/^\d{16}$/'];
            $rules["{$p}.tempat_lahir"] = [$w, 'string', 'max:255'];
            $rules["{$p}.tgl_lahir"] = [$w, 'date', 'before_or_equal:today'];
            $rules["{$p}.pendidikan"] = [$w, 'string', 'max:50'];
            $rules["{$p}.alamat"] = [$w, 'string', 'max:1000'];
            $rules["{$p}.desa"] = [$w, 'string', 'max:255'];
            $rules["{$p}.no_seri_buku"] = array_filter([
                $w, 'string', 'max:50',
                $p === 'suami' ? 'different:istri.no_seri_buku' : null,
                $this->aturanSeriUnik($arsipId),
            ]);
        }

        return $rules;
    }

    private function aturanSeriUnik(?int $arsipId): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail) use ($arsipId) {
            if (blank($value)) {
                return;
            }

            $sudahAda = CalonPengantin::where('no_seri_buku', $value)
                ->when($arsipId, fn ($q) => $q->whereHas('pernikahan', fn ($p) => $p->where('arsip_id', '!=', $arsipId)))
                ->exists();

            if ($sudahAda) {
                $fail('Nomor seri buku nikah ini sudah tercatat di arsip lain.');
            }
        };
    }

    private function aturanWakaf(string $w, ?int $arsipId): array
    {
        $rules = [
            'wakaf.no_aiw' => [$w, 'string', 'max:50', Rule::unique('wakaf', 'no_aiw')->ignore($arsipId, 'arsip_id')],
            'wakaf.tgl_ikrar' => [$w, 'date'],
            'wakaf.jenis_harta' => [$w, 'string', 'max:100'],
            'wakaf.luas_m2' => [$w, 'numeric', 'min:0', 'max:9999999999'],
            'wakaf.alamat_objek' => [$w, 'string', 'max:1000'],
            'wakaf.desa' => [$w, 'string', 'max:255'],
            'wakaf.peruntukan' => [$w, 'string', 'max:255'],
            'wakaf.no_sertifikat' => ['nullable', 'string', 'max:100'],
        ];

        foreach (['wakif', 'nazhir'] as $p) {
            $rules["{$p}.nama"] = [$p === 'wakif' ? 'required' : $w, 'string', 'max:255'];
            $rules["{$p}.jenis"] = ['nullable', Rule::in(['perorangan', 'organisasi'])];
            $rules["{$p}.alamat"] = [$w, 'string', 'max:1000'];
        }

        return $rules;
    }

    private function aturanMasjid(string $w): array
    {
        return [
            'masjid.nama' => ['required', 'string', 'max:255'],
            'masjid.jenis' => ['required', Rule::in(['masjid', 'musala'])],
            'masjid.alamat' => [$w, 'string', 'max:1000'],
            'masjid.desa' => [$w, 'string', 'max:255'],
            'masjid.tahun_berdiri' => [$w, 'integer', 'between:1000,2100'],
            'masjid.daya_tampung' => [$w, 'integer', 'min:0'],
            'masjid.status_tanah' => [$w, Rule::in(['wakaf', 'hak_milik', 'sewa', 'lainnya'])],
        ] + $this->aturanPengurus();
    }

    private function aturanMajelis(string $w): array
    {
        return [
            'majelis.nama' => ['required', 'string', 'max:255'],
            'majelis.alamat' => [$w, 'string', 'max:1000'],
            'majelis.desa' => [$w, 'string', 'max:255'],
            'majelis.pengasuh' => [$w, 'string', 'max:255'],
            'majelis.tahun_berdiri' => [$w, 'integer', 'between:1000,2100'],
            'majelis.jumlah_jamaah' => [$w, 'integer', 'min:0'],
            'majelis.jadwal_kegiatan' => ['nullable', 'string', 'max:255'],
        ] + $this->aturanPengurus();
    }

    private function aturanPengurus(): array
    {
        return [
            'pengurus' => ['nullable', 'array', 'max:20'],
            'pengurus.*.nama' => ['nullable', 'string', 'max:255'],
            'pengurus.*.jabatan' => ['nullable', 'string', 'max:255'],
            'pengurus.*.no_hp' => ['nullable', 'string', 'max:20'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':Attribute wajib diisi.',
            'string' => ':Attribute tidak valid.',
            'max' => ':Attribute maksimal :max.',
            'min' => ':Attribute minimal :min.',
            'between' => ':Attribute harus antara :min dan :max.',
            'date' => ':Attribute harus berupa tanggal yang valid.',
            'before_or_equal' => ':Attribute tidak boleh melewati hari ini.',
            'regex' => ':Attribute harus berupa 16 digit angka.',
            'in' => ':Attribute yang dipilih tidak valid.',
            'integer' => ':Attribute harus berupa angka bulat.',
            'numeric' => ':Attribute harus berupa angka.',
            'unique' => ':Attribute sudah tercatat di arsip lain.',
            'different' => 'Nomor seri suami dan istri tidak boleh sama.',
            'array' => ':Attribute tidak valid.',
        ];
    }

    public function attributes(): array
    {
        $dasar = [
            'nama' => 'Nama', 'nik' => 'NIK', 'tempat_lahir' => 'Tempat lahir', 'tgl_lahir' => 'Tanggal lahir',
            'pendidikan' => 'Pendidikan', 'alamat' => 'Alamat', 'desa' => 'Desa', 'no_seri_buku' => 'Nomor seri buku nikah',
            'no_akta' => 'Nomor akta', 'tgl_akad' => 'Tanggal akad', 'tempat_akad' => 'Tempat akad',
            'tgl_pencatatan' => 'Tanggal pencatatan', 'nama_penghulu' => 'Nama penghulu', 'hubungan' => 'Hubungan wali',
            'jenis_wali' => 'Jenis wali', 'no_aiw' => 'Nomor AIW', 'tgl_ikrar' => 'Tanggal ikrar', 'jenis_harta' => 'Jenis harta',
            'luas_m2' => 'Luas tanah', 'alamat_objek' => 'Alamat objek', 'peruntukan' => 'Peruntukan',
            'no_sertifikat' => 'Nomor sertifikat', 'jenis' => 'Jenis', 'tahun_berdiri' => 'Tahun berdiri',
            'daya_tampung' => 'Daya tampung', 'status_tanah' => 'Status tanah', 'pengasuh' => 'Pengasuh',
            'jumlah_jamaah' => 'Jumlah jamaah', 'jadwal_kegiatan' => 'Jadwal kegiatan', 'jabatan' => 'Jabatan', 'no_hp' => 'Nomor HP',
            'nomor_arsip' => 'Nomor arsip', 'lokasi_penyimpanan' => 'Lokasi penyimpanan',
            'catatan_lokasi' => 'Catatan lokasi', 'tampil_publik' => 'Tampil publik',
        ];
        $akhiran = [
            'suami' => 'suami', 'istri' => 'istri', 'wali' => '', 'wakif' => 'wakif', 'nazhir' => 'nazhir',
            'masjid' => 'masjid', 'majelis' => 'majelis', 'pengurus' => 'pengurus',
        ];

        $hasil = [];
        foreach (array_keys($this->rules()) as $kunci) {
            $bagian = explode('.', $kunci);
            $kolom = end($bagian);
            $label = $dasar[$kolom] ?? str_replace('_', ' ', $kolom);
            $hasil[$kunci] = trim($label . ' ' . ($akhiran[$bagian[0]] ?? ''));
        }

        return $hasil;
    }
}
