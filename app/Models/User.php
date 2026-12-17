<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'id_user';

    protected $fillable = [
        'name',
        'email',
        'password',
        'no_hp',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function hasRole(string|array $roles): bool
    {
        return in_array($this->role, (array) $roles, true);
    }

    public function getRoleLabelAttribute(): string
    {
        return match ($this->role) {
            'guru_bk' => 'Guru BK',
            'wali_kelas' => 'Wali Kelas',
            'wali_siswa' => 'Wali Siswa',
            'siswa' => 'Siswa',
            default => ucfirst($this->role),
        };
    }

    public function siswa(): HasOne
    {
        return $this->hasOne(Siswa::class, 'id_user', 'id_user');
    }

    public function waliSiswa(): HasOne
    {
        return $this->hasOne(WaliSiswa::class, 'id_user', 'id_user');
    }

    public function rombonganBelajars(): HasMany
    {
        return $this->hasMany(RombonganBelajar::class, 'id_wali_kelas', 'id_user');
    }

    public function laporanDibuat(): HasMany
    {
        return $this->hasMany(LaporanPermasalahan::class, 'id_pelapor', 'id_user');
    }
}
