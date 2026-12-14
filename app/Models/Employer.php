<?php

namespace App\Models;

use App\Support\Status;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employer extends Model
{
    protected $table = 'employer';
    protected $fillable = ['user_id', 'tipe', 'nama_usaha', 'jabatan', 'telepon', 'kota', 'alamat', 'nib', 'situs_web', 'deskripsi_kebutuhan', 'terverifikasi_pada'];

    protected function casts(): array
    {
        return ['terverifikasi_pada' => 'datetime'];
    }

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function lowongan(): HasMany { return $this->hasMany(Lowongan::class); }

    public function nama(): string { return $this->nama_usaha ?: $this->user->name; }
    public function tipeLabel(): string { return Status::TIPE_EMPLOYER[$this->tipe] ?? $this->tipe; }
}
