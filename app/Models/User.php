<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

/** Akun masuk untuk ketiga aktor: Mahasiswa, Employer, Admin. */
class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'peran', 'status_akun', 'email_verified_at'];

    protected $hidden = ['password', 'remember_token', 'kode_verifikasi'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'kode_dikirim_pada' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function mahasiswa(): HasOne { return $this->hasOne(Mahasiswa::class); }
    public function employer(): HasOne { return $this->hasOne(Employer::class); }
    public function admin(): HasOne { return $this->hasOne(Admin::class); }
    public function verifikasi(): HasMany { return $this->hasMany(Verifikasi::class)->latest('diajukan_pada'); }

    public function isMahasiswa(): bool { return $this->peran === 'mahasiswa'; }
    public function isEmployer(): bool { return $this->peran === 'employer'; }
    public function isAdmin(): bool { return $this->peran === 'admin'; }
    public function terverifikasi(): bool { return $this->status_akun === 'terverifikasi'; }

    /** Halaman awal setelah masuk, sesuai peran. */
    public function beranda(): string
    {
        return match ($this->peran) {
            'mahasiswa' => route('mahasiswa.lowongan.index'),
            'employer' => route('employer.dashboard'),
            default => route('admin.dashboard'),
        };
    }

    public function inisial(): string
    {
        $p = preg_split('/\s+/', trim($this->name));
        return strtoupper(mb_substr($p[0] ?? '', 0, 1) . mb_substr($p[1] ?? '', 0, 1));
    }
}
