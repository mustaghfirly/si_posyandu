<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class Laporan extends Model
{
    public const KELOMPOK = [
        'balita' => 'Balita',
        'ibu_hamil' => 'Ibu hamil',
        'lansia' => 'Lansia',
    ];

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

    // Hitung ulang total dari kunjungan yang saat ini terhubung ke laporan ini
    public function hitungUlang(): void
    {
        $this->update([
            'total_kunjungan' => $this->kunjungan()->count(),
            'total_rujukan' => $this->kunjungan()->where('status_rujukan', true)->count(),
        ]);
    }

    // Rekap per kelompok sasaran dari kunjungan yang terhubung ke laporan ini
    public function rekap(): Collection
    {
        $baris = Kunjungan::query()
            ->select(
                'pengunjung.kategori',
                DB::raw('count(*) as jumlah'),
                DB::raw('sum(kunjungan.status_rujukan) as rujukan'),
                DB::raw('sum(kunjungan.status_pmt) as pmt')
            )
            ->join('pengunjung', 'pengunjung.nik', '=', 'kunjungan.nik')
            ->where('kunjungan.no_laporan', $this->no_laporan)
            ->groupBy('pengunjung.kategori')
            ->get()
            ->keyBy('kategori');

        return collect(self::KELOMPOK)->map(fn($label, $kunci) => [
            'label' => $label,
            'jumlah' => (int) ($baris[$kunci]->jumlah ?? 0),
            'rujukan' => (int) ($baris[$kunci]->rujukan ?? 0),
            'pmt' => (int) ($baris[$kunci]->pmt ?? 0),
        ])->values();
    }
}
