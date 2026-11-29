<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
}
