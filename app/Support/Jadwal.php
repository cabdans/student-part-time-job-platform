<?php

namespace App\Support;

/** Grid availability/jadwal: 7 hari × 4 slot (Bagian 10 dokumen spesifikasi, Opsi A). */
class Jadwal
{
    public const HARI = ['senin' => 'Sen', 'selasa' => 'Sel', 'rabu' => 'Rab', 'kamis' => 'Kam', 'jumat' => 'Jum', 'sabtu' => 'Sab', 'minggu' => 'Min'];
    public const HARI_PANJANG = ['senin' => 'Senin', 'selasa' => 'Selasa', 'rabu' => 'Rabu', 'kamis' => 'Kamis', 'jumat' => 'Jumat', 'sabtu' => 'Sabtu', 'minggu' => 'Minggu'];
    public const SLOT = [
        'pagi' => ['label' => 'Pagi', 'jam' => '07.00–11.00', 'durasi' => 4],
        'siang' => ['label' => 'Siang', 'jam' => '11.00–15.00', 'durasi' => 4],
        'sore' => ['label' => 'Sore', 'jam' => '15.00–19.00', 'durasi' => 4],
        'malam' => ['label' => 'Malam', 'jam' => '19.00–22.00', 'durasi' => 3],
    ];

    /** Semua kunci valid "hari-slot". */
    public static function semuaKunci(): array
    {
        $k = [];
        foreach (array_keys(self::HARI) as $h) foreach (array_keys(self::SLOT) as $s) $k[] = "$h-$s";
        return $k;
    }

    /** Total jam per minggu dari daftar kunci slot (BR-15). */
    public static function totalJam(array $kunci): int
    {
        return array_sum(array_map(fn ($k) => self::SLOT[explode('-', $k)[1]]['durasi'] ?? 0, $kunci));
    }

    /** Teks ringkas: "Sel, Kam · Sore 15.00–19.00 WIB". */
    public static function teks(array $kunci, bool $fleksibel = false, bool $denganJam = true): string
    {
        if ($fleksibel) return 'Jadwal fleksibel';
        if (! $kunci) return 'Belum ada jadwal';
        $perHari = [];
        foreach ($kunci as $k) { [$h, $s] = explode('-', $k); $perHari[$h][] = $s; }
        $grup = [];
        foreach (array_keys(self::HARI) as $h) {
            if (! isset($perHari[$h])) continue;
            $slots = array_values(array_filter(array_keys(self::SLOT), fn ($s) => in_array($s, $perHari[$h])));
            $grup[implode('+', $slots)][] = $h;
        }
        $bagian = [];
        foreach ($grup as $slots => $hari) {
            $s = explode('+', $slots);
            $label = implode(' + ', array_map(fn ($x) => self::SLOT[$x]['label'], $s));
            $jam = $denganJam && count($s) === 1 ? ' ' . self::SLOT[$s[0]]['jam'] : '';
            $bagian[] = implode(', ', array_map(fn ($h) => self::HARI[$h], $hari)) . ' · ' . $label . $jam;
        }
        return implode('; ', $bagian) . ($denganJam ? ' WIB' : '');
    }

    /**
     * Kecocokan jadwal lowongan dengan availability (BR-18): cocok bila seluruh slot kerja ada di availability.
     * @return array{tipe:string,cocok:int,total:int,teks:string}
     */
    public static function kecocokan(array $jadwal, bool $fleksibel, array $availability): array
    {
        if ($fleksibel) return ['tipe' => 'flex', 'cocok' => 0, 'total' => 0, 'teks' => 'Jadwal fleksibel'];
        $total = count($jadwal);
        $cocok = count(array_intersect($jadwal, $availability));
        $tipe = $total > 0 && $cocok === $total ? 'full' : ($cocok > 0 ? 'part' : 'none');
        return ['tipe' => $tipe, 'cocok' => $cocok, 'total' => $total, 'teks' => "Cocok {$cocok}/{$total} slot"];
    }
}
