<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriMasalah extends Model
{
    protected $table = 'kategori_masalahs';
    protected $primaryKey = 'id_kategori_masalah';

    protected $fillable = [
        'nama_kategori',
        'nilai_min',
        'nilai_max',
        'keterangan_tindak_lanjut',
    ];

    protected function casts(): array
    {
        return [
            'nilai_min' => 'float',
            'nilai_max' => 'float',
        ];
    }

    public function klasifikasiSiswas(): HasMany
    {
        return $this->hasMany(KlasifikasiSiswa::class, 'id_kategori_masalah', 'id_kategori_masalah');
    }
}
