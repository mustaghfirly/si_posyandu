<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PemeriksaanLansia extends Model
{
    protected $table = 'pemeriksaan_lansia';
    protected $primaryKey = 'no_kunjungan';
    public $incrementing = false;

    protected $fillable = [
        'no_kunjungan',
        'imt',
        'gula_darah',
        'kolesterol',
        'tes_mental',
        'hasil_screening',
        'status_imunisasi',
    ];

    public function kunjungan(): BelongsTo
    {
        return $this->belongsTo(Kunjungan::class, 'no_kunjungan', 'no_kunjungan');
    }
}
