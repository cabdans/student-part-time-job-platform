<?php

namespace App\Models;

use App\Support\Kampus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class PerguruanTinggi extends Model
{
    protected $table = 'perguruan_tinggi';
    protected $fillable = ['nama', 'singkatan', 'jenis', 'domain_email'];

    public const JENIS = ['negeri' => 'Perguruan Tinggi Negeri', 'swasta' => 'Perguruan Tinggi Swasta'];

    public function mahasiswa(): HasMany
    {
        return $this->hasMany(Mahasiswa::class);
    }

    /** @return string[] */
    public function daftarDomain(): array
    {
        return Kampus::pecahDomain($this->domain_email);
    }

    /** Cocok bila domain email sama persis atau subdomain dari salah satu domain kampus. */
    public function cocokDomain(string $email): bool
    {
        $at = strrpos($email, '@');
        if ($at === false) return false;
        $host = strtolower(substr($email, $at + 1));
        foreach ($this->daftarDomain() as $d) {
            if ($host === $d || str_ends_with($host, '.' . $d)) return true;
        }
        return false;
    }

    public function label(): string
    {
        return $this->singkatan ? "{$this->nama} ({$this->singkatan})" : $this->nama;
    }

    /** Opsi dropdown berkelompok: ['Perguruan Tinggi Negeri' => [id => label], ...] */
    public static function opsiBerkelompok(Collection $semua): array
    {
        $hasil = [];
        foreach (self::JENIS as $kunci => $judul) {
            $grup = $semua->where('jenis', $kunci)->sortBy('nama')->mapWithKeys(fn ($p) => [$p->id => $p->label()])->all();
            if ($grup) $hasil[$judul] = $grup;
        }
        return $hasil;
    }
}
