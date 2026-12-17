<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KlasifikasiSiswa extends Model
{
    protected $table = 'klasifikasi_siswas';
    protected $primaryKey = 'id_klasifikasi_siswa';

    protected $fillable = [
        'id_anggota_kelas',
        'id_kategori_masalah',
        'id_penetap_bk',
        'tanggal_penetapan',
        'catatan_bk',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_penetapan' => 'datetime',
        ];
    }

    public function anggotaKelas(): BelongsTo
    {
        return $this->belongsTo(AnggotaKelas::class, 'id_anggota_kelas', 'id_anggota_kelas');
    }

    public function kategoriMasalah(): BelongsTo
    {
        return $this->belongsTo(KategoriMasalah::class, 'id_kategori_masalah', 'id_kategori_masalah');
    }

    public function penetapBk(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_penetap_bk', 'id_user');
    }
}
