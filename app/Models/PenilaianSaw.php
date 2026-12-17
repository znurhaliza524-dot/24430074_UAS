<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PenilaianSaw extends Model
{
    protected $table = 'penilaian_saws';
    protected $primaryKey = 'id_penilaian_saw';

    protected $fillable = [
        'id_anggota_kelas',
        'id_kriteria',
        'id_sub_kriteria',
        'id_penilai',
    ];

    public function anggotaKelas(): BelongsTo
    {
        return $this->belongsTo(AnggotaKelas::class, 'id_anggota_kelas', 'id_anggota_kelas');
    }

    public function kriteria(): BelongsTo
    {
        return $this->belongsTo(Kriteria::class, 'id_kriteria', 'id_kriteria');
    }

    public function subKriteria(): BelongsTo
    {
        return $this->belongsTo(SubKriteria::class, 'id_sub_kriteria', 'id_sub_kriteria');
    }

    public function penilai(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_penilai', 'id_user');
    }
}
