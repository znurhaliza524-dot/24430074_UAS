<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RombonganBelajar extends Model
{
    protected $table = 'rombongan_belajars';
    protected $primaryKey = 'id_rombongan_belajar';

    protected $fillable = [
        'id_semester',
        'id_kelas',
        'id_wali_kelas',
    ];

    public function semester(): BelongsTo
    {
        return $this->belongsTo(Semester::class, 'id_semester', 'id_semester');
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'id_kelas', 'id_kelas');
    }

    public function waliKelas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_wali_kelas', 'id_user');
    }

    public function anggotaKelas(): HasMany
    {
        return $this->hasMany(AnggotaKelas::class, 'id_rombongan_belajar', 'id_rombongan_belajar');
    }
}
