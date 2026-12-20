<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CalonPengantin extends Model
{
    protected $table = 'calon_pengantin';

    protected $fillable = [
        'pernikahan_id', 'peran', 'nik', 'nama', 'tempat_lahir', 'tgl_lahir',
        'pendidikan', 'alamat', 'desa', 'no_seri_buku', 'foto_path',
    ];

    protected $hidden = ['nik', 'nik_hash'];

    protected $casts = [
        'tgl_lahir' => 'date',
        'nik' => 'encrypted',
    ];

    protected static function booted(): void
    {
        // nik_hash dipakai untuk mencari NIK tanpa membuka data terenkripsi
        static::saving(function (self $model) {
            $model->nik_hash = filled($model->nik) ? self::hashNik($model->nik) : null;
        });
    }

    public static function hashNik(string $nik): string
    {
        return hash_hmac('sha256', preg_replace('/\D/', '', $nik), config('app.key'));
    }

    public function pernikahan(): BelongsTo
    {
        return $this->belongsTo(Pernikahan::class, 'pernikahan_id');
    }
}
