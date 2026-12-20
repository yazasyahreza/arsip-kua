<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WaliNikah extends Model
{
    protected $table = 'wali_nikah';

    protected $fillable = ['pernikahan_id', 'nama', 'hubungan', 'jenis_wali'];

    public function pernikahan(): BelongsTo
    {
        return $this->belongsTo(Pernikahan::class, 'pernikahan_id');
    }
}
