<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kelas extends Model
{
    protected $table = 'kelas';
    protected $primaryKey = 'id_kelas';

    protected $fillable = [
        'nama_kelas',
        'tingkat',
    ];

    public function rombonganBelajars(): HasMany
    {
        return $this->hasMany(RombonganBelajar::class, 'id_kelas', 'id_kelas');
    }
}
