<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DetailLaporanSiswa extends Model
{
    protected $table = 'detail_laporan_siswas';
    protected $primaryKey = 'id_detail_laporan';

    protected $fillable = [
        'id_laporan',
        'id_anggota_kelas',
        'id_guru_bk',
        'peran_siswa',
        'catatan_klarifikasi',
        'is_kategori_berat',
    ];

    protected function casts(): array
    {
        return [
            'is_kategori_berat' => 'boolean',
        ];
    }

    public function laporan(): BelongsTo
    {
        return $this->belongsTo(LaporanPermasalahan::class, 'id_laporan', 'id_laporan');
    }

    public function anggotaKelas(): BelongsTo
    {
        return $this->belongsTo(AnggotaKelas::class, 'id_anggota_kelas', 'id_anggota_kelas');
    }

    public function guruBk(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_guru_bk', 'id_user');
    }

    public function pembinaans(): HasMany
    {
        return $this->hasMany(Pembinaan::class, 'id_detail_laporan', 'id_detail_laporan');
    }

    public function suratPanggilans(): HasMany
    {
        return $this->hasMany(SuratPanggilan::class, 'id_detail_laporan', 'id_detail_laporan');
    }

    public function suratPeringatans(): HasMany
    {
        return $this->hasMany(SuratPeringatan::class, 'id_detail_laporan', 'id_detail_laporan');
    }
}
