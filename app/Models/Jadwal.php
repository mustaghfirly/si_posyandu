<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jadwal extends Model
{
    protected $table = 'jadwal';
    protected $primaryKey = 'no_jadwal';

    protected $fillable = ['tgl_posyandu', 'sasaran_posyandu'];

    protected $casts = [
        'tgl_posyandu' => 'date',
        'sasaran_posyandu' => 'array',
    ];

    // Tampilan kode seperti di desain: J-003
    protected function kode(): Attribute
    {
        return Attribute::get(fn() => 'J-' . str_pad((string) $this->no_jadwal, 3, '0', STR_PAD_LEFT));
    }

    public function kunjungan(): HasMany
    {
        return $this->hasMany(Kunjungan::class, 'no_jadwal', 'no_jadwal');
    }
}
