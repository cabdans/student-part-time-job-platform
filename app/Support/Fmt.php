<?php

namespace App\Support;

use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

/** Format tampilan sesuai EYD V: Rp50.000, 31 Oktober 2026. */
class Fmt
{
    public static function rupiah(?int $n): string
    {
        return $n === null ? 'Rp—' : 'Rp' . number_format($n, 0, ',', '.');
    }

    public static function tanggal($d, bool $pendek = false): string
    {
        if (! $d) return '—';
        $c = $d instanceof CarbonInterface ? $d : Carbon::parse($d);
        return $c->locale('id')->translatedFormat($pendek ? 'j M Y' : 'j F Y');
    }

    public static function sejak($d): string
    {
        return $d ? Carbon::parse($d)->locale('id')->diffForHumans() : '—';
    }

    public static function npmSamar(?string $npm): string
    {
        if (! $npm) return '—';
        return substr($npm, 0, 2) . str_repeat('•', max(strlen($npm) - 5, 3)) . substr($npm, -3);
    }

    public static function emailSamar(string $email): string
    {
        [$u, $d] = explode('@', $email) + [1 => ''];
        return mb_substr($u, 0, 1) . '•••@' . $d;
    }
}
