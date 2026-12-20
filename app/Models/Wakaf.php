<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Wakaf extends Model
{
    protected $table = 'wakaf';

    protected $fillable = [
        'arsip_id', 'no_aiw', 'tgl_ikrar', 'jenis_harta', 'luas_m2',
        'alamat_objek', 'desa', 'peruntukan', 'no_sertifikat',
    ];

    protected $casts = [
        'tgl_ikrar' => 'date',
        'luas_m2' => 'decimal:2',
    ];

    public function arsip(): BelongsTo
    {
        return $this->belongsTo(Arsip::class, 'arsip_id');
    }

    public function pihak(): HasMany
    {
        return $this->hasMany(PihakWakaf::class, 'wakaf_id');
    }
}
