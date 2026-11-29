<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PemeriksaanBalita extends Model
{
    protected $table = 'pemeriksaan_balita';
    protected $primaryKey = 'no_kunjungan';
    public $incrementing = false;

    protected $fillable = ['no_kunjungan', 'status_gizi', 'imunisasi'];

    public function kunjungan(): BelongsTo
    {
        return $this->belongsTo(Kunjungan::class, 'no_kunjungan', 'no_kunjungan');
    }
}
