<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class AnggotaKelas extends Model
{
    protected $table = 'anggota_kelas';
    protected $primaryKey = 'id_anggota_kelas';

    protected $fillable = [
        'id_rombongan_belajar',
        'id_siswa',
    ];

    public function rombonganBelajar(): BelongsTo
    {
        return $this->belongsTo(RombonganBelajar::class, 'id_rombongan_belajar', 'id_rombongan_belajar');
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'id_siswa', 'id_siswa');
    }

    public function detailLaporanSiswas(): HasMany
    {
        return $this->hasMany(DetailLaporanSiswa::class, 'id_anggota_kelas', 'id_anggota_kelas');
    }

    public function penilaianSaws(): HasMany
    {
        return $this->hasMany(PenilaianSaw::class, 'id_anggota_kelas', 'id_anggota_kelas');
    }

    public function klasifikasiSiswa(): HasOne
    {
        return $this->hasOne(KlasifikasiSiswa::class, 'id_anggota_kelas', 'id_anggota_kelas');
    }
}
