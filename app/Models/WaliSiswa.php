<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WaliSiswa extends Model
{
    protected $table = 'wali_siswas';
    protected $primaryKey = 'id_wali_siswa';

    protected $fillable = [
        'id_user',
        'hubungan',
        'alamat',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function siswas(): HasMany
    {
        return $this->hasMany(Siswa::class, 'id_wali_siswa', 'id_wali_siswa');
    }
}
