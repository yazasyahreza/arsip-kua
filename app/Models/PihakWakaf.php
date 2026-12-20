<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PihakWakaf extends Model
{
    protected $table = 'pihak_wakaf';

    protected $fillable = ['wakaf_id', 'peran', 'jenis', 'nama', 'alamat'];

    public function wakaf(): BelongsTo
    {
        return $this->belongsTo(Wakaf::class, 'wakaf_id');
    }
}
