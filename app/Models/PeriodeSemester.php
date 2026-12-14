<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PeriodeSemester extends Model
{
    protected $table = 'periode_semester';
    protected $fillable = ['nama', 'tanggal_mulai', 'batas_berlaku', 'hari_pengingat', 'aktif'];

    protected function casts(): array
    {
        return ['tanggal_mulai' => 'date', 'batas_berlaku' => 'date', 'aktif' => 'boolean'];
    }

    public static function aktif(): ?self
    {
        return static::where('aktif', true)->latest('tanggal_mulai')->first();
    }
}
