<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pengunjung extends Model
{
    protected $table = 'pengunjung';
    protected $primaryKey = 'nik';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['nik', 'nama', 'tanggal_lahir', 'kategori', 'no_whatsapp', 'nama_wali'];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    public function kunjungan(): HasMany
    {
        return $this->hasMany(Kunjungan::class, 'nik', 'nik');
    }
}
