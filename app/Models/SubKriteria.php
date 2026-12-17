<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SubKriteria extends Model
{
    protected $table = 'sub_kriterias';
    protected $primaryKey = 'id_sub_kriteria';

    protected $fillable = [
        'id_kriteria',
        'nama_sub_kriteria',
        'range_keterangan',
        'nilai_rating',
    ];

    protected function casts(): array
    {
        return [
            'nilai_rating' => 'float',
        ];
    }

    public function kriteria(): BelongsTo
    {
        return $this->belongsTo(Kriteria::class, 'id_kriteria', 'id_kriteria');
    }

    public function penilaianSaws(): HasMany
    {
        return $this->hasMany(PenilaianSaw::class, 'id_sub_kriteria', 'id_sub_kriteria');
    }
}
