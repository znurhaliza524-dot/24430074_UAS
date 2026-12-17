<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Semester extends Model
{
    protected $table = 'semesters';
    protected $primaryKey = 'id_semester';

    protected $fillable = [
        'tahun_mulai',
        'tahun_selesai',
        'semester',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'tahun_mulai' => 'integer',
            'tahun_selesai' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function getLabelAttribute(): string
    {
        return "{$this->tahun_mulai}/{$this->tahun_selesai} - {$this->semester}";
    }

    public function rombonganBelajars(): HasMany
    {
        return $this->hasMany(RombonganBelajar::class, 'id_semester', 'id_semester');
    }

    public function bobotKriterias(): HasMany
    {
        return $this->hasMany(BobotKriteria::class, 'id_semester', 'id_semester');
    }
}
