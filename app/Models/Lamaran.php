<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lamaran extends Model
{
    protected $table = 'lamaran';

    /** Hasil Jadwal::kecocokan() untuk tampilan — properti biasa, tidak disimpan ke database. */
    public ?array $cocok = null;
    protected $fillable = ['lowongan_id', 'mahasiswa_id', 'pesan', 'tautan_portofolio', 'cv_file', 'status', 'catatan_employer', 'dikirim_pada'];

    protected function casts(): array
    {
        return ['dikirim_pada' => 'datetime'];
    }

    public function lowongan(): BelongsTo { return $this->belongsTo(Lowongan::class); }
    public function mahasiswa(): BelongsTo { return $this->belongsTo(Mahasiswa::class); }
}
