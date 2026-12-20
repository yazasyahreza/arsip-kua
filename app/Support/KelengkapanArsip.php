<?php

namespace App\Support;

use App\Models\Arsip;
use Illuminate\Support\Facades\Cache;

/**
 * Menghitung seberapa lengkap data sebuah arsip (persen kolom yang terisi).
 * Kolom yang memang opsional (mis. nomor sertifikat, jadwal kegiatan) tidak dihitung.
 */
class KelengkapanArsip
{
    public const RELASI = [
        'jenisArsip',
        'pernikahan.calonPengantin', 'pernikahan.wali',
        'wakaf.pihak', 'masjid', 'majelisTaklim', 'pengurus',
    ];

    /** @return array{persen:int, terisi:int, total:int, kosong:array<int,string>} */
    public static function hitung(Arsip $a): array
    {
        $a->loadMissing(self::RELASI);

        $cek = match (Kategori::slugDariKode($a->jenisArsip->kode)) {
            'nikah' => self::nikah($a),
            'wakaf' => self::wakaf($a),
            'masjid' => self::masjid($a),
            'majelis' => self::majelis($a),
        };

        $total = count($cek);
        $terisi = count(array_filter($cek));

        return [
            'persen' => $total > 0 ? (int) round($terisi / $total * 100) : 100,
            'terisi' => $terisi,
            'total' => $total,
            'kosong' => array_keys(array_filter($cek, fn ($ada) => ! $ada)),
        ];
    }

    /** Ringkasan seluruh arsip, disimpan 10 menit agar tidak berat. */
    public static function ringkasan(?int $kuaId): array
    {
        return Cache::remember('kelengkapan:' . ($kuaId ?? 'semua'), 600, function () use ($kuaId) {
            $total = 0;
            $belum = 0;
            $jumlahPersen = 0;

            Arsip::query()
                ->when($kuaId, fn ($q) => $q->where('kua_id', $kuaId))
                ->with(self::RELASI)
                ->chunkById(200, function ($kumpulan) use (&$total, &$belum, &$jumlahPersen) {
                    foreach ($kumpulan as $a) {
                        $h = self::hitung($a);
                        $total++;
                        $jumlahPersen += $h['persen'];
                        if ($h['persen'] < 100) {
                            $belum++;
                        }
                    }
                });

            return [
                'belum_lengkap' => $belum,
                'rata_rata' => $total > 0 ? (int) round($jumlahPersen / $total) : 100,
            ];
        });
    }

    private static function nikah(Arsip $a): array
    {
        $p = $a->pernikahan;
        $cek = [];

        foreach ([
            'no_akta' => 'Nomor akta', 'tgl_akad' => 'Tanggal akad', 'tempat_akad' => 'Tempat akad',
            'tgl_pencatatan' => 'Tanggal pencatatan', 'nama_penghulu' => 'Nama penghulu',
        ] as $kolom => $label) {
            $cek[$label] = filled($p?->{$kolom});
        }

        foreach (['suami' => 'suami', 'istri' => 'istri'] as $peran => $sebutan) {
            $c = $p?->calonPengantin->firstWhere('peran', $peran);

            foreach ([
                'nama' => 'Nama', 'nik' => 'NIK', 'tempat_lahir' => 'Tempat lahir', 'tgl_lahir' => 'Tanggal lahir',
                'pendidikan' => 'Pendidikan', 'alamat' => 'Alamat', 'desa' => 'Desa', 'no_seri_buku' => 'Nomor seri buku',
            ] as $kolom => $label) {
                // NIK terenkripsi: cukup cek ada isinya, tanpa membuka isinya
                $cek["{$label} {$sebutan}"] = $kolom === 'nik'
                    ? filled($c?->getRawOriginal('nik'))
                    : filled($c?->{$kolom});
            }
        }

        $wali = $p?->wali->first();
        $cek['Nama wali'] = filled($wali?->nama);
        $cek['Hubungan wali'] = filled($wali?->hubungan);

        return $cek;
    }

    private static function wakaf(Arsip $a): array
    {
        $k = $a->wakaf;
        $cek = [];

        foreach ([
            'no_aiw' => 'Nomor AIW', 'tgl_ikrar' => 'Tanggal ikrar', 'jenis_harta' => 'Jenis harta', 'luas_m2' => 'Luas tanah',
            'alamat_objek' => 'Alamat objek', 'desa' => 'Desa', 'peruntukan' => 'Peruntukan',
        ] as $kolom => $label) {
            $cek[$label] = filled($k?->{$kolom});
        }

        foreach (['wakif' => 'wakif', 'nazhir' => 'nazhir'] as $peran => $sebutan) {
            $b = $k?->pihak->firstWhere('peran', $peran);
            $cek["Nama {$sebutan}"] = filled($b?->nama);
            $cek["Alamat {$sebutan}"] = filled($b?->alamat);
        }

        return $cek;
    }

    private static function masjid(Arsip $a): array
    {
        $m = $a->masjid;
        $cek = [];

        foreach ([
            'nama' => 'Nama', 'jenis' => 'Jenis', 'alamat' => 'Alamat', 'desa' => 'Desa',
            'tahun_berdiri' => 'Tahun berdiri', 'daya_tampung' => 'Daya tampung', 'status_tanah' => 'Status tanah',
        ] as $kolom => $label) {
            $cek[$label] = filled($m?->{$kolom});
        }
        $cek['Pengurus'] = $a->pengurus->isNotEmpty();

        return $cek;
    }

    private static function majelis(Arsip $a): array
    {
        $j = $a->majelisTaklim;
        $cek = [];

        foreach ([
            'nama' => 'Nama', 'alamat' => 'Alamat', 'desa' => 'Desa', 'pengasuh' => 'Pengasuh',
            'tahun_berdiri' => 'Tahun berdiri', 'jumlah_jamaah' => 'Jumlah jamaah',
        ] as $kolom => $label) {
            $cek[$label] = filled($j?->{$kolom});
        }
        $cek['Pengurus'] = $a->pengurus->isNotEmpty();

        return $cek;
    }
}
