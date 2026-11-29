<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Petugas extends Model
{
    protected $table = 'petugas';
    protected $primaryKey = 'kode_petugas';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['kode_petugas', 'user_id', 'nama', 'jabatan', 'no_hp'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
