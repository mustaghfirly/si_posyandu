<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Kunjungan extends Model
{
    protected $table = 'kunjungan';
    protected $primaryKey = 'no_kunjungan';

    protected $fillable = [
        'nik',
        'kode_kader',
        'kode_petugas',
        'no_jadwal',
        'no_laporan',
        'tanggal',
        'berat_badan',
        'tinggi_badan',
        'tensi',
        'keterangan',
        'status_rujukan',
        'status_pmt',
        'status_tahap',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'berat_badan' => 'decimal:2',
        'tinggi_badan' => 'decimal:2',
        'status_rujukan' => 'boolean',
        'status_pmt' => 'boolean',
    ];

    public function pengunjung(): BelongsTo
    {
        return $this->belongsTo(Pengunjung::class, 'nik', 'nik');
    }

    public function kader(): BelongsTo
    {
        return $this->belongsTo(Petugas::class, 'kode_kader', 'kode_petugas');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(Petugas::class, 'kode_petugas', 'kode_petugas');
    }

    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(Jadwal::class, 'no_jadwal', 'no_jadwal');
    }

    public function laporan(): BelongsTo
    {
        return $this->belongsTo(Laporan::class, 'no_laporan', 'no_laporan');
    }

    public function balita(): HasOne
    {
        return $this->hasOne(PemeriksaanBalita::class, 'no_kunjungan', 'no_kunjungan');
    }

    public function bumil(): HasOne
    {
        return $this->hasOne(PemeriksaanBumil::class, 'no_kunjungan', 'no_kunjungan');
    }

    public function lansia(): HasOne
    {
        return $this->hasOne(PemeriksaanLansia::class, 'no_kunjungan', 'no_kunjungan');
    }
}
