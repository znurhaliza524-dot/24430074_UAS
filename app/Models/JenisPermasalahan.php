<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisPermasalahan extends Model
{
    protected $table = 'jenis_permasalahans';
    protected $primaryKey = 'id_jenis_permasalahan';

    protected $fillable = [
        'kode_masalah',
        'nama_permasalahan',
        'bidang_bk',
        'deskripsi',
    ];

    public function laporanPermasalahans(): HasMany
    {
        return $this->hasMany(LaporanPermasalahan::class, 'id_jenis_permasalahan', 'id_jenis_permasalahan');
    }
}
