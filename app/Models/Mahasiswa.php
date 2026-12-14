<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mahasiswa extends Model
{
    protected $table = 'mahasiswa';
    protected $fillable = ['user_id', 'perguruan_tinggi_id', 'program_studi', 'jenjang', 'semester', 'tahun_angkatan', 'telepon', 'berlaku_sampai', 'catatan_availability'];
    protected $hidden = ['npm', 'npm_hash'];

    protected function casts(): array
    {
        return ['npm' => 'encrypted', 'berlaku_sampai' => 'date'];
    }

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function perguruanTinggi(): BelongsTo { return $this->belongsTo(PerguruanTinggi::class); }
    public function availability(): HasMany { return $this->hasMany(Availability::class); }
    public function lamaran(): HasMany { return $this->hasMany(Lamaran::class); }

    /** NPM disimpan terenkripsi; hash HMAC dipakai untuk cek duplikasi per perguruan tinggi (BR-02). */
    public static function hashNpm(string $npm): string
    {
        return hash_hmac('sha256', preg_replace('/\D/', '', $npm), (string) config('app.key'));
    }

    public function setNpm(string $npm): void
    {
        $this->npm = preg_replace('/\D/', '', $npm);
        $this->npm_hash = static::hashNpm($npm);
    }

    /** @return string[] kunci "hari-slot" */
    public function slotKunci(): array
    {
        return $this->availability->map(fn ($a) => "{$a->hari}-{$a->slot}")->all();
    }
}
