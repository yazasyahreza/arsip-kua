<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Masjid extends Model
{
    protected $table = 'masjid';

    protected $fillable = [
        'arsip_id', 'nama', 'jenis', 'alamat', 'desa',
        'tahun_berdiri', 'daya_tampung', 'status_tanah',
    ];

    public function arsip(): BelongsTo
    {
        return $this->belongsTo(Arsip::class, 'arsip_id');
    }
}
