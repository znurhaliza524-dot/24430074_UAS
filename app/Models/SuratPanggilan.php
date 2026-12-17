<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SuratPanggilan extends Model
{
    protected $table = 'surat_panggilans';
    protected $primaryKey = 'id_surat_panggilan';

    protected $fillable = [
        'id_detail_laporan',
        'id_guru_bk',
        'nomor_surat',
        'tanggal_surat',
        'tujuan_pemanggilan',
        'jadwal_pertemuan',
        'tempat_pertemuan',
        'status_kehadiran',
        'tanggal_diterima_wali',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_surat' => 'date',
            'jadwal_pertemuan' => 'datetime',
            'tanggal_diterima_wali' => 'datetime',
        ];
    }

    public function detailLaporan(): BelongsTo
    {
        return $this->belongsTo(DetailLaporanSiswa::class, 'id_detail_laporan', 'id_detail_laporan');
    }

    public function guruBk(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_guru_bk', 'id_user');
    }
}
