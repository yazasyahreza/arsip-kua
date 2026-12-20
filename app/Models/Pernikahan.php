<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pernikahan extends Model
{
    protected $table = 'pernikahan';

    protected $fillable = [
        'arsip_id', 'no_akta', 'tgl_akad', 'tempat_akad', 'tgl_pencatatan', 'nama_penghulu',
    ];

    protected $casts = [
        'tgl_akad' => 'date',
        'tgl_pencatatan' => 'date',
    ];

    public function arsip(): BelongsTo
    {
        return $this->belongsTo(Arsip::class, 'arsip_id');
    }

    public function calonPengantin(): HasMany
    {
        return $this->hasMany(CalonPengantin::class, 'pernikahan_id');
    }

    public function suami(): HasOne
    {
        return $this->hasOne(CalonPengantin::class, 'pernikahan_id')->where('peran', 'suami');
    }

    public function istri(): HasOne
    {
        return $this->hasOne(CalonPengantin::class, 'pernikahan_id')->where('peran', 'istri');
    }

    public function wali(): HasMany
    {
        return $this->hasMany(WaliNikah::class, 'pernikahan_id');
    }
}
