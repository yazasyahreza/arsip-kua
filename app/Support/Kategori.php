<?php

namespace App\Support;

use App\Models\JenisArsip;

/**
 * Daftar kategori arsip. Slug dipakai di alamat URL, kode cocok dengan tabel jenis_arsip.
 */
class Kategori
{
    public const DAFTAR = [
        'nikah' => ['kode' => 'NKH', 'nama' => 'Nikah', 'deskripsi' => 'Data pasangan, wali, akta, dan nomor seri buku nikah.'],
        'wakaf' => ['kode' => 'WKF', 'nama' => 'Wakaf', 'deskripsi' => 'Data ikrar wakaf, objek tanah, wakif, dan nazhir.'],
        'masjid' => ['kode' => 'MSJ', 'nama' => 'Masjid', 'deskripsi' => 'Data masjid atau musala beserta pengurusnya.'],
        'majelis' => ['kode' => 'MJL', 'nama' => 'Majelis Taklim', 'deskripsi' => 'Data majelis taklim, pengasuh, dan pengurus.'],
    ];

    public static function semua(): array
    {
        return self::DAFTAR;
    }

    public static function ada(?string $slug): bool
    {
        return $slug !== null && isset(self::DAFTAR[$slug]);
    }

    public static function kode(string $slug): string
    {
        return self::DAFTAR[$slug]['kode'];
    }

    public static function nama(string $slug): string
    {
        return self::DAFTAR[$slug]['nama'];
    }

    public static function slugDariKode(string $kode): string
    {
        foreach (self::DAFTAR as $slug => $info) {
            if ($info['kode'] === $kode) {
                return $slug;
            }
        }

        abort(404);
    }

    public static function jenisId(string $slug): int
    {
        return (int) JenisArsip::where('kode', self::kode($slug))->value('id');
    }
}
