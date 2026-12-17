<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SuratPeringatan extends Model
{
    protected $table = 'surat_peringatans';
    protected $primaryKey = 'id_surat_peringatan';

    protected $fillable = [
        'id_detail_laporan',
        'id_guru_bk',
        'nomor_surat',
        'tanggal_surat',
        'jenis_surat',
        'arahan_pembinaan',
        'pernyataan_siswa',
        'status_penyampaian',
        'tanggal_diterima_wali',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_surat' => 'date',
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
