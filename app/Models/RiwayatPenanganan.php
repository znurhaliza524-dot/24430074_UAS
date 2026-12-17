<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatPenanganan extends Model
{
    protected $table = 'riwayat_penanganans';
    protected $primaryKey = 'id_riwayat';

    protected $fillable = [
        'id_laporan',
        'id_user',
        'status_penanganan',
        'catatan_konfirmasi',
        'waktu_aksi',
    ];

    protected function casts(): array
    {
        return [
            'waktu_aksi' => 'datetime',
        ];
    }

    public function laporan(): BelongsTo
    {
        return $this->belongsTo(LaporanPermasalahan::class, 'id_laporan', 'id_laporan');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}
