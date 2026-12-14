<?php

namespace App\Models;

use App\Support\Fmt;
use App\Support\Jadwal;
use App\Support\Status;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lowongan extends Model
{
    protected $table = 'lowongan';

    /** Hasil Jadwal::kecocokan() untuk tampilan — properti biasa, tidak disimpan ke database. */
    public ?array $cocok = null;
    protected $guarded = ['id', 'employer_id', 'status', 'dimoderasi_oleh', 'dimoderasi_pada', 'dipublikasikan_pada'];

    protected function casts(): array
    {
        return [
            'jadwal_fleksibel' => 'boolean',
            'jenjang_diterima' => 'array',
            'batas_lamaran' => 'date',
            'dimoderasi_pada' => 'datetime',
            'dipublikasikan_pada' => 'datetime',
        ];
    }

    public function employer(): BelongsTo { return $this->belongsTo(Employer::class); }
    public function jadwal(): HasMany { return $this->hasMany(JadwalLowongan::class); }
    public function lamaran(): HasMany { return $this->hasMany(Lamaran::class); }

    /** Lowongan yang tampil ke Mahasiswa: lolos moderasi dan batas lamaran belum lewat (BR-12, BR-17). */
    public function scopeTampil(Builder $q): Builder
    {
        return $q->where('status', 'publik')->whereDate('batas_lamaran', '>=', today());
    }

    public function slotKunci(): array
    {
        return $this->jadwal->map(fn ($j) => "{$j->hari}-{$j->slot}")->all();
    }

    public function judul(): string { return $this->posisi ?: '(Draft tanpa judul)'; }
    public function jenisLabel(): string { return Status::JENIS_KERJA[$this->jenis_kerja] ?? '—'; }
    public function sistemLabel(): string { return Status::SISTEM_KERJA[$this->sistem_kerja] ?? '—'; }
    public function lokasiLabel(): string
    {
        if ($this->sistem_kerja === 'remote') return 'Remote';
        return trim(($this->kota ?? '—') . ($this->area ? ' · ' . $this->area : ''));
    }
    public function jadwalLabel(): string { return Jadwal::teks($this->slotKunci(), $this->jadwal_fleksibel); }
    public function durasiLabel(): string { return $this->durasi_nilai ? "{$this->durasi_nilai} {$this->durasi_satuan}" : '—'; }
    public function bebanLabel(): string { return $this->beban_kerja_jam_minggu ? "{$this->beban_kerja_jam_minggu} jam/minggu" : '—'; }
    public function gajiLabel(): string
    {
        if (! $this->gaji_min) return 'Rp—';
        $g = Fmt::rupiah($this->gaji_min) . ($this->gaji_maks ? '–' . Fmt::rupiah($this->gaji_maks) : '');
        return $g . '/' . ($this->satuan_gaji ?? '…');
    }

    /** Daftar baris job desk/kriteria (satu per baris). */
    public static function baris(?string $teks): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r?\n/', (string) $teks))));
    }
}
