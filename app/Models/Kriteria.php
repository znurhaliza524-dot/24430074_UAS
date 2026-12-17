<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kriteria extends Model
{
    protected $table = 'kriterias';
    protected $primaryKey = 'id_kriteria';

    protected $fillable = [
        'kode_kriteria',
        'nama_kriteria',
        'atribut',
    ];

    public function bobotKriterias(): HasMany
    {
        return $this->hasMany(BobotKriteria::class, 'id_kriteria', 'id_kriteria');
    }

    public function subKriterias(): HasMany
    {
        return $this->hasMany(SubKriteria::class, 'id_kriteria', 'id_kriteria')->orderBy('nilai_rating');
    }

    public function penilaianSaws(): HasMany
    {
        return $this->hasMany(PenilaianSaw::class, 'id_kriteria', 'id_kriteria');
    }
}
