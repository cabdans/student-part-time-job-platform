<?php

namespace App\Services;

use App\Mail\KodeVerifikasiMail;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/** Kode 6 digit untuk verifikasi email (K1). Berlaku 10 menit, maks. 3 percobaan, kirim ulang setelah 60 detik. */
class KodeVerifikasi
{
    public const MENIT_BERLAKU = 10;
    public const DETIK_KIRIM_ULANG = 60;
    public const MAKS_PERCOBAAN = 3;
    public const PESAN_GAGAL = 'Email kode verifikasi gagal dikirim. Coba "Kirim ulang kode" beberapa saat lagi. Bila tetap gagal, hubungi Admin.';

    /** @return bool true bila email berhasil diserahkan ke mailer. */
    public static function kirim(User $user): bool
    {
        $kode = (string) random_int(100000, 999999);
        $user->forceFill(['kode_verifikasi' => $kode, 'kode_dikirim_pada' => now(), 'kode_percobaan' => 0])->save();
        try {
            Mail::to($user->email, $user->name)->send(new KodeVerifikasiMail($user, $kode));
            return true;
        } catch (\Throwable $e) {
            Log::warning('Gagal mengirim kode verifikasi ke ' . $user->email . ': ' . $e->getMessage());
            return false;
        }
    }

    /** Email belum benar-benar dikirim (MAIL_MAILER=log/array) — kode ditampilkan di layar khusus mode lokal. */
    public static function modeTanpaKirim(): bool
    {
        return in_array(config('mail.default'), ['log', 'array'], true);
    }

    public static function sisaDetikKirimUlang(User $user): int
    {
        if (! $user->kode_dikirim_pada) return 0;
        return max(0, self::DETIK_KIRIM_ULANG - (int) $user->kode_dikirim_pada->diffInSeconds(now()));
    }
}
