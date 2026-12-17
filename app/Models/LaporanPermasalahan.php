<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LaporanPermasalahan extends Model
{
    protected $table = 'laporan_permasalahans';
    protected $primaryKey = 'id_laporan';

    protected $fillable = [
        'kode_laporan',
        'id_pelapor',
        'id_jenis_permasalahan',
        'tanggal_kejadian',
        'uraian_kejadian',
        'kronologi',
        'dampak',
        'status_penanganan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kejadian' => 'date',
        ];
    }

    public function pelapor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_pelapor', 'id_user');
    }

    public function jenisPermasalahan(): BelongsTo
    {
        return $this->belongsTo(JenisPermasalahan::class, 'id_jenis_permasalahan', 'id_jenis_permasalahan');
    }

    public function detailLaporanSiswas(): HasMany
    {
        return $this->hasMany(DetailLaporanSiswa::class, 'id_laporan', 'id_laporan');
    }

    public function riwayatPenanganans(): HasMany
    {
        return $this->hasMany(RiwayatPenanganan::class, 'id_laporan', 'id_laporan')->orderBy('waktu_aksi');
    }
}
