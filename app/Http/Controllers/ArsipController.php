<?php

namespace App\Http\Controllers;

use App\Http\Requests\SimpanArsipRequest;
use App\Models\Arsip;
use App\Models\CalonPengantin;
use App\Models\LogAktivitas;
use App\Models\MajelisTaklim;
use App\Models\Masjid;
use App\Models\Pengurus;
use App\Models\Pernikahan;
use App\Models\PihakWakaf;
use App\Models\WaliNikah;
use App\Models\Wakaf;
use App\Support\Kategori;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ArsipController extends Controller
{
    private const RELASI_DETAIL = [
        'jenisArsip', 'kua', 'pembuat', 'pengubah',
        'pernikahan.calonPengantin', 'pernikahan.wali',
        'wakaf.pihak', 'masjid', 'majelisTaklim', 'pengurus',
    ];

    /** Arsip yang boleh dilihat: KUA sendiri, atau semua KUA untuk admin kabupaten. */
    private function dapatDilihat(): Builder
    {
        $saya = auth()->user();
        $query = Arsip::query();

        if (! $saya->isAdminKabupaten()) {
            $query->where('kua_id', $saya->kua_id);
        }

        // Petugas hanya melihat bidang tugasnya. Tanpa bidang, tidak melihat apa pun.
        if ($saya->isPetugas()) {
            $query->whereIn('jenis_arsip_id', array_map(
                fn (string $slug) => Kategori::jenisId($slug),
                array_keys($saya->daftarKategori())
            ));
        }

        return $query;
    }

    /** Arsip yang boleh diubah: hanya milik KUA petugas yang login. */
    private function dapatDiubah(string $kategori): Builder
    {
        return Arsip::query()
            ->where('kua_id', auth()->user()->kua_id)
            ->where('jenis_arsip_id', Kategori::jenisId($kategori));
    }

    // ------------------------------------------------------------------ daftar

    public function index(Request $request): View
    {
        $cari = $request->string('q')->trim()->toString();
        $slug = $request->string('kategori')->toString();

        // Kepala KUA dan admin selalu melihat satu jenis arsip per halaman (bawaan: nikah)
        if (! $request->user()->isPetugas() && ! Kategori::ada($slug)) {
            $slug = 'nikah';
        }

        $arsip = $this->dapatDilihat()
            ->with(['jenisArsip', 'kua', 'pernikahan', 'wakaf.pihak', 'masjid', 'majelisTaklim'])
            ->when(Kategori::ada($slug), fn (Builder $q) => $q->where('jenis_arsip_id', Kategori::jenisId($slug)))
            ->when($cari !== '', fn (Builder $q) => $this->terapkanPencarian(
                $q, $cari, $request->user()->isPetugas() ? (string) $request->user()->bidang : $slug))
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('arsip.index', [
            'arsip' => $arsip,
            'cari' => $cari,
            'slug' => Kategori::ada($slug) ? $slug : null,
        ]);
    }

    /** Kolom yang dicari mengikuti isian tiap jenis arsip. Judul sudah memuat nama utamanya. */
    private function terapkanPencarian(Builder $query, string $cari, string $jenis): Builder
    {
        $like = "%{$cari}%";

        return $query->where(function (Builder $w) use ($like, $jenis) {
            $w->where('judul', 'like', $like)
              ->orWhere('nomor_arsip', 'like', $like)
              ->orWhere('lokasi_penyimpanan', 'like', $like);

            match ($jenis) {
                'nikah' => $w->orWhereHas('pernikahan.wali', fn ($x) => $x->where('nama', 'like', $like)),
                'wakaf' => $w
                    ->orWhereHas('wakaf', fn ($x) => $x->where('no_aiw', 'like', $like)->orWhere('desa', 'like', $like))
                    ->orWhereHas('wakaf.pihak', fn ($x) => $x->where('nama', 'like', $like)),
                'masjid' => $w->orWhereHas('masjid', fn ($x) => $x->where('desa', 'like', $like)),
                'majelis' => $w->orWhereHas('majelisTaklim',
                    fn ($x) => $x->where('pengasuh', 'like', $like)->orWhere('desa', 'like', $like)),
                default => null,
            };
        });
    }

    // ------------------------------------------------------------------ tambah

    /** Petugas hanya punya satu bidang, jadi tidak perlu memilih kategori: langsung ke formulir. */
    public function pilih(): RedirectResponse
    {
        $saya = auth()->user();
        abort_unless($saya->bisaMengelolaArsip(), 403, 'Anda belum diberi bidang tugas oleh Kepala KUA.');

        return redirect()->route('arsip.create', $saya->bidang);
    }

    public function create(string $kategori): View
    {
        return view('arsip.form', [
            'kategori' => $kategori,
            'arsip' => null,
            'data' => $this->dataAwal(),
        ]);
    }

    public function store(SimpanArsipRequest $request, string $kategori): RedirectResponse
    {
        $saya = $request->user();
        $d = $request->validated();

        $arsip = DB::transaction(function () use ($d, $kategori, $saya) {
            $arsip = Arsip::create($this->atributArsip($d, $kategori) + [
                // Hanya terpakai bila formulir tidak mengirim pilihannya (nikah)
                'tampil_publik' => true,
                'kua_id' => $saya->kua_id,
                'jenis_arsip_id' => Kategori::jenisId($kategori),
                'dibuat_oleh' => $saya->id,
                'diubah_oleh' => $saya->id,
                'nomor_arsip' => filled($d['nomor_arsip'] ?? null)
                    ? $d['nomor_arsip']
                    : $this->nomorBerikut($saya->kua_id, $kategori),
            ]);

            $this->simpanDetail($arsip, $kategori, $d);

            return $arsip;
        });

        LogAktivitas::catat('tambah', 'arsip', $arsip->id, null, [
            'kategori' => $kategori,
            'nomor_arsip' => $arsip->nomor_arsip,
            'judul' => $arsip->judul,
            'lokasi_penyimpanan' => $arsip->lokasi_penyimpanan,
        ]);

        // "Simpan dan tambah lagi": berguna saat memindahkan banyak arsip lama dari rak yang sama
        if ($request->input('lanjut') === 'tambah') {
            return redirect()->route('arsip.create', $kategori)
                ->withInput(Arr::only($d, ['lokasi_penyimpanan']))
                ->with('status', "Arsip {$arsip->nomor_arsip} tersimpan. Silakan isi arsip berikutnya.");
        }

        return redirect()->route('arsip.show', ['kategori' => $kategori, 'arsip' => $arsip->id])
            ->with('status', 'Arsip berhasil disimpan.');
    }

    // ------------------------------------------------------------------ lihat

    public function show(string $kategori, int $arsip): View
    {
        $model = $this->dapatDilihat()
            ->where('jenis_arsip_id', Kategori::jenisId($kategori))
            ->with(self::RELASI_DETAIL)
            ->findOrFail($arsip);

        return view('arsip.show', ['kategori' => $kategori, 'arsip' => $model]);
    }

    // ------------------------------------------------------------------ ubah

    public function edit(string $kategori, int $arsip): View
    {
        $model = $this->dapatDiubah($kategori)->with(self::RELASI_DETAIL)->findOrFail($arsip);

        return view('arsip.form', [
            'kategori' => $kategori,
            'arsip' => $model,
            'data' => $this->dataDariModel($model, $kategori),
        ]);
    }

    public function update(SimpanArsipRequest $request, string $kategori, int $arsip): RedirectResponse
    {
        $model = $this->dapatDiubah($kategori)->findOrFail($arsip);
        $d = $request->validated();
        $lama = $model->only(['nomor_arsip', 'judul', 'lokasi_penyimpanan', 'catatan_lokasi', 'tampil_publik']);

        DB::transaction(function () use ($model, $d, $kategori, $request) {
            $atribut = $this->atributArsip($d, $kategori) + ['diubah_oleh' => $request->user()->id];
            if (filled($d['nomor_arsip'] ?? null)) {
                $atribut['nomor_arsip'] = $d['nomor_arsip'];
            }

            $model->update($atribut);
            $this->simpanDetail($model, $kategori, $d);
        });

        $model->refresh();
        $baru = $model->only(['nomor_arsip', 'judul', 'lokasi_penyimpanan', 'catatan_lokasi', 'tampil_publik']);

        LogAktivitas::catat('ubah', 'arsip', $model->id, $lama, $baru);

        if ($lama['lokasi_penyimpanan'] !== $baru['lokasi_penyimpanan']) {
            LogAktivitas::catat('pindah_lokasi', 'arsip', $model->id,
                ['lokasi_penyimpanan' => $lama['lokasi_penyimpanan']],
                ['lokasi_penyimpanan' => $baru['lokasi_penyimpanan']]);
        }

        return redirect()->route('arsip.show', ['kategori' => $kategori, 'arsip' => $model->id])
            ->with('status', 'Perubahan arsip berhasil disimpan.');
    }

    // ------------------------------------------------------------------ simpan per kategori

    private function atributArsip(array $d, string $kategori): array
    {
        return [
            'judul' => $this->buatJudul($kategori, $d),
            'lokasi_penyimpanan' => $d['lokasi_penyimpanan'],
            'catatan_lokasi' => $d['catatan_lokasi'] ?? null,
            'tanggal_arsip' => match ($kategori) {
                'nikah' => $d['pernikahan']['tgl_akad'] ?? null,
                'wakaf' => $d['wakaf']['tgl_ikrar'] ?? null,
                default => null,
            },
        ] + (array_key_exists('tampil_publik', $d) ? ['tampil_publik' => (bool) $d['tampil_publik']] : []);
    }

    private function buatJudul(string $kategori, array $d): string
    {
        return match ($kategori) {
            'nikah' => $d['suami']['nama'] . ' & ' . $d['istri']['nama'],
            'wakaf' => 'Wakaf ' . $d['wakif']['nama']
                . (filled($d['wakaf']['desa'] ?? null) ? ' (' . $d['wakaf']['desa'] . ')' : ''),
            'masjid' => $d['masjid']['nama'],
            'majelis' => $d['majelis']['nama'],
        };
    }

    private function nomorBerikut(int $kuaId, string $kategori): string
    {
        $kode = Kategori::kode($kategori);
        $posisi = strlen($kode) + 2; // karakter sesudah "KODE-"

        $terakhir = (int) Arsip::where('kua_id', $kuaId)
            ->where('nomor_arsip', 'like', $kode . '-%')
            ->max(DB::raw("CAST(SUBSTRING(nomor_arsip, {$posisi}) AS UNSIGNED)"));

        return sprintf('%s-%05d', $kode, $terakhir + 1);
    }

    private function simpanDetail(Arsip $arsip, string $kategori, array $d): void
    {
        match ($kategori) {
            'nikah' => $this->simpanNikah($arsip, $d),
            'wakaf' => $this->simpanWakaf($arsip, $d),
            'masjid' => $this->simpanMasjid($arsip, $d),
            'majelis' => $this->simpanMajelis($arsip, $d),
        };
    }

    private function simpanNikah(Arsip $arsip, array $d): void
    {
        $p = Pernikahan::updateOrCreate(['arsip_id' => $arsip->id], $d['pernikahan']);

        foreach (['suami', 'istri'] as $peran) {
            CalonPengantin::updateOrCreate(['pernikahan_id' => $p->id, 'peran' => $peran], $d[$peran]);
        }

        $wali = $d['wali'] ?? [];
        if (filled($wali['nama'] ?? null)) {
            WaliNikah::updateOrCreate(['pernikahan_id' => $p->id], $wali);
        }
    }

    private function simpanWakaf(Arsip $arsip, array $d): void
    {
        $w = Wakaf::updateOrCreate(['arsip_id' => $arsip->id], $d['wakaf']);

        foreach (['wakif', 'nazhir'] as $peran) {
            $baris = $d[$peran] ?? [];
            if (filled($baris['nama'] ?? null)) {
                PihakWakaf::updateOrCreate(['wakaf_id' => $w->id, 'peran' => $peran], [
                    'jenis' => $baris['jenis'] ?? 'perorangan',
                    'nama' => $baris['nama'],
                    'alamat' => $baris['alamat'] ?? null,
                ]);
            }
        }
    }

    private function simpanMasjid(Arsip $arsip, array $d): void
    {
        Masjid::updateOrCreate(['arsip_id' => $arsip->id], $d['masjid']);
        $this->simpanPengurus($arsip, $d['pengurus'] ?? []);
    }

    private function simpanMajelis(Arsip $arsip, array $d): void
    {
        MajelisTaklim::updateOrCreate(['arsip_id' => $arsip->id], $d['majelis']);
        $this->simpanPengurus($arsip, $d['pengurus'] ?? []);
    }

    private function simpanPengurus(Arsip $arsip, array $baris): void
    {
        $arsip->pengurus()->delete();

        foreach ($baris as $b) {
            if (filled($b['nama'] ?? null)) {
                Pengurus::create([
                    'arsip_id' => $arsip->id,
                    'nama' => $b['nama'],
                    'jabatan' => $b['jabatan'] ?? null,
                    'no_hp' => $b['no_hp'] ?? null,
                ]);
            }
        }
    }

    // ------------------------------------------------------------------ data untuk formulir

    private function dataAwal(): array
    {
        return [
            'tampil_publik' => true,
            'wali' => ['jenis_wali' => 'nasab'],
            'wakif' => ['jenis' => 'perorangan'],
            'nazhir' => ['jenis' => 'perorangan'],
            'masjid' => ['jenis' => 'masjid'],
            'pengurus' => [
                ['jabatan' => 'Ketua'], ['jabatan' => 'Sekretaris'], ['jabatan' => 'Bendahara'], [], [],
            ],
        ];
    }

    private function tgl($tanggal): ?string
    {
        return $tanggal ? $tanggal->format('Y-m-d') : null;
    }

    private function dataDariModel(Arsip $a, string $kategori): array
    {
        $d = [
            'nomor_arsip' => $a->nomor_arsip,
            'lokasi_penyimpanan' => $a->lokasi_penyimpanan,
            'catatan_lokasi' => $a->catatan_lokasi,
            'tampil_publik' => $a->tampil_publik,
        ];

        if ($kategori === 'nikah' && $a->pernikahan) {
            $p = $a->pernikahan;
            $d['pernikahan'] = [
                'no_akta' => $p->no_akta,
                'tgl_akad' => $this->tgl($p->tgl_akad),
                'tempat_akad' => $p->tempat_akad,
                'tgl_pencatatan' => $this->tgl($p->tgl_pencatatan),
                'nama_penghulu' => $p->nama_penghulu,
            ];
            foreach (['suami', 'istri'] as $peran) {
                $c = $p->calonPengantin->firstWhere('peran', $peran);
                $d[$peran] = $c ? [
                    'nama' => $c->nama, 'nik' => $c->nik, 'tempat_lahir' => $c->tempat_lahir,
                    'tgl_lahir' => $this->tgl($c->tgl_lahir), 'pendidikan' => $c->pendidikan,
                    'alamat' => $c->alamat, 'desa' => $c->desa, 'no_seri_buku' => $c->no_seri_buku,
                ] : [];
            }
            $w = $p->wali->first();
            $d['wali'] = $w ? $w->only(['nama', 'hubungan', 'jenis_wali']) : ['jenis_wali' => 'nasab'];
        }

        if ($kategori === 'wakaf' && $a->wakaf) {
            $k = $a->wakaf;
            $d['wakaf'] = [
                'no_aiw' => $k->no_aiw, 'tgl_ikrar' => $this->tgl($k->tgl_ikrar), 'jenis_harta' => $k->jenis_harta,
                'luas_m2' => $k->luas_m2, 'alamat_objek' => $k->alamat_objek, 'desa' => $k->desa,
                'peruntukan' => $k->peruntukan, 'no_sertifikat' => $k->no_sertifikat,
            ];
            foreach (['wakif', 'nazhir'] as $peran) {
                $b = $k->pihak->firstWhere('peran', $peran);
                $d[$peran] = $b ? $b->only(['jenis', 'nama', 'alamat']) : ['jenis' => 'perorangan'];
            }
        }

        if ($kategori === 'masjid' && $a->masjid) {
            $d['masjid'] = $a->masjid->only(['nama', 'jenis', 'alamat', 'desa', 'tahun_berdiri', 'daya_tampung', 'status_tanah']);
        }

        if ($kategori === 'majelis' && $a->majelisTaklim) {
            $d['majelis'] = $a->majelisTaklim->only(['nama', 'alamat', 'desa', 'pengasuh', 'tahun_berdiri', 'jumlah_jamaah', 'jadwal_kegiatan']);
        }

        if (in_array($kategori, ['masjid', 'majelis'], true)) {
            $baris = $a->pengurus->map(fn ($x) => $x->only(['nama', 'jabatan', 'no_hp']))->values()->all();
            while (count($baris) < 5) {
                $baris[] = [];
            }
            $d['pengurus'] = $baris;
        }

        return $d;
    }

    public function destroy(string $kategori, int $arsip): RedirectResponse
    {
        $model = $this->dapatDiubah($kategori)->findOrFail($arsip);

        // Snapshot identitas untuk jejak audit (tanpa NIK dan data pribadi lain)
        $lama = $model->only(['nomor_arsip', 'judul', 'lokasi_penyimpanan']) + ['kategori' => $kategori];

        DB::transaction(function () use ($model) {
            // Hapus eksplisit, tidak bergantung pada cascade di migrasi
            $model->pengurus()->delete();

            if ($p = $model->pernikahan) {
                $p->calonPengantin()->delete();
                $p->wali()->delete();
                $p->delete();
            }
            if ($w = $model->wakaf) {
                $w->pihak()->delete();
                $w->delete();
            }
            $model->masjid()->delete();
            $model->majelisTaklim()->delete();

            $model->delete();
        });

        LogAktivitas::catat('hapus', 'arsip', $arsip, $lama, null);

        return redirect()->route('arsip.index')
            ->with('status', "Arsip {$lama['nomor_arsip']} berhasil dihapus.");
    }
}
