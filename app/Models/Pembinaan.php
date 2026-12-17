<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembinaan extends Model
{
    protected $table = 'pembinaans';
    protected $primaryKey = 'id_pembinaan';

    protected $fillable = [
        'id_detail_laporan',
        'id_guru_bk',
        'tanggal_pembinaan',
        'jenis_layanan',
        'uraian_penyelesaian',
        'perkembangan',
        'tampilkan_ke_wali',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pembinaan' => 'date',
            'tampilkan_ke_wali' => 'boolean',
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
