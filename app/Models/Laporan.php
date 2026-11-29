<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Laporan extends Model
{
    protected $table = 'laporan';
    protected $primaryKey = 'no_laporan';

    protected $fillable = [
        'periode_bulan',
        'periode_tahun',
        'total_kunjungan',
        'total_rujukan',
        'status_kirim',
        'dikirim_pada',
    ];

    protected $casts = ['dikirim_pada' => 'datetime'];

    // Tampilan periode, contoh: "November 2026"
    protected function periode(): Attribute
    {
        return Attribute::get(
            fn() => Carbon::create($this->periode_tahun, $this->periode_bulan, 1)
                ->locale('id')
                ->translatedFormat('F Y')
        );
    }

    public function kunjungan(): HasMany
    {
        return $this->hasMany(Kunjungan::class, 'no_laporan', 'no_laporan');
    }
}
