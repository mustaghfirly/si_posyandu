<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PemeriksaanBumil extends Model
{
    protected $table = 'pemeriksaan_bumil';
    protected $primaryKey = 'no_kunjungan';
    public $incrementing = false;

    protected $fillable = ['no_kunjungan', 'usia_kehamilan', 'lila', 'hasil_pemeriksaan'];

    public function kunjungan(): BelongsTo
    {
        return $this->belongsTo(Kunjungan::class, 'no_kunjungan', 'no_kunjungan');
    }
}
