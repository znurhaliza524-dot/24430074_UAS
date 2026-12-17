<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Siswa extends Model
{
    protected $table = 'siswas';
    protected $primaryKey = 'id_siswa';

    protected $fillable = [
        'id_user',
        'id_wali_siswa',
        'nis',
        'nisn',
        'jenis_kelamin',
        'alamat',
        'status_aktif',
    ];

    protected function casts(): array
    {
        return [
            'status_aktif' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function waliSiswa(): BelongsTo
    {
        return $this->belongsTo(WaliSiswa::class, 'id_wali_siswa', 'id_wali_siswa');
    }

    public function anggotaKelas(): HasMany
    {
        return $this->hasMany(AnggotaKelas::class, 'id_siswa', 'id_siswa');
    }
}
