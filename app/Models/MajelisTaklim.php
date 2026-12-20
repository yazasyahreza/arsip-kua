<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MajelisTaklim extends Model
{
    protected $table = 'majelis_taklim';

    protected $fillable = [
        'arsip_id', 'nama', 'alamat', 'desa', 'pengasuh',
        'tahun_berdiri', 'jumlah_jamaah', 'jadwal_kegiatan',
    ];

    public function arsip(): BelongsTo
    {
        return $this->belongsTo(Arsip::class, 'arsip_id');
    }
}
