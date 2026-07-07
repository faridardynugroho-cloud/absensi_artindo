<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'nohp',
        'jabatan',
        'password',
        'role',
        'status',
        'reset_password',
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
            'reset_password' => 'boolean',
        ];
    }

    // ================= Relasi =================

    public function absensis(): HasMany
    {
        return $this->hasMany(Absensi::class);
    }

    public function absensiDiApprove(): HasMany
    {
        return $this->hasMany(Absensi::class, 'approved_by');
    }

    public function kegiatanUsers(): HasMany
    {
        return $this->hasMany(KegiatanUser::class);
    }

    public function kegiatanDibuat(): HasMany
    {
        return $this->hasMany(Kegiatan::class, 'dibuat_oleh');
    }

    // ================= Helper =================

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isKaryawan(): bool
    {
        return $this->role === 'karyawan';
    }

    public function isAktif(): bool
    {
        return $this->status === 'aktif';
    }

    public function sudahResetPassword(): bool
    {
        return (bool) $this->reset_password;
    }
}