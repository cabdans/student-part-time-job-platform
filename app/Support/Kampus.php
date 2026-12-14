<?php

namespace App\Support;

/**
 * Daftar awal perguruan tinggi (dipakai migrasi & seeder).
 *
 * Urutan "populer" = 10 PTN dan 10 PTS teratas Indonesia versi Webometrics edisi Januari 2026
 * (rekap Medcom.id). Webometrics mengukur visibilitas web, bukan mutu akademik.
 * Ditambah Universitas Widyatama (kampus tim pengembang).
 *
 * domain_email = domain resmi kampus, dipisah koma. Subdomain ikut diterima
 * (mis. ugm.ac.id juga menerima @mail.ugm.ac.id, its.ac.id menerima @student.its.ac.id).
 * [ASUMSI] Domain email mahasiswa tiap kampus belum dikonfirmasi satu per satu — Admin bisa
 * mengubahnya di menu Perguruan Tinggi.
 */
final class Kampus
{
    public const SUMBER = 'Webometrics Ranking Web of Universities, edisi Januari 2026';

    /** [nama, singkatan, jenis, domain] */
    public const DAFTAR = [
        ['Universitas Indonesia', 'UI', 'negeri', 'ui.ac.id'],
        ['Universitas Gadjah Mada', 'UGM', 'negeri', 'ugm.ac.id'],
        ['Institut Teknologi Bandung', 'ITB', 'negeri', 'itb.ac.id'],
        ['IPB University', 'IPB', 'negeri', 'ipb.ac.id'],
        ['Universitas Brawijaya', 'UB', 'negeri', 'ub.ac.id'],
        ['Universitas Diponegoro', 'Undip', 'negeri', 'undip.ac.id'],
        ['Universitas Sebelas Maret', 'UNS', 'negeri', 'uns.ac.id'],
        ['Institut Teknologi Sepuluh Nopember', 'ITS', 'negeri', 'its.ac.id'],
        ['Universitas Hasanuddin', 'Unhas', 'negeri', 'unhas.ac.id'],
        ['Universitas Pendidikan Indonesia', 'UPI', 'negeri', 'upi.edu'],

        ['Universitas Bina Nusantara', 'BINUS', 'swasta', 'binus.ac.id'],
        ['Telkom University', 'Tel-U', 'swasta', 'telkomuniversity.ac.id'],
        ['Universitas Muhammadiyah Yogyakarta', 'UMY', 'swasta', 'umy.ac.id'],
        ['Universitas Muhammadiyah Malang', 'UMM', 'swasta', 'umm.ac.id'],
        ['Universitas Muhammadiyah Surakarta', 'UMS', 'swasta', 'ums.ac.id'],
        ['Universitas Medan Area', 'UMA', 'swasta', 'uma.ac.id'],
        ['Universitas Pelita Harapan', 'UPH', 'swasta', 'uph.edu'],
        ['Universitas Kristen Satya Wacana', 'UKSW', 'swasta', 'uksw.edu'],
        ['Universitas Katolik Parahyangan', 'Unpar', 'swasta', 'unpar.ac.id'],
        ['Universitas Ahmad Dahlan', 'UAD', 'swasta', 'uad.ac.id'],

        ['Universitas Widyatama', 'UTama', 'swasta', 'widyatama.ac.id'],
    ];

    /** Penyedia email umum yang tidak boleh dipakai sebagai domain kampus. */
    public const EMAIL_PRIBADI = ['gmail.com', 'googlemail.com', 'yahoo.com', 'yahoo.co.id', 'ymail.com', 'outlook.com', 'outlook.co.id',
        'hotmail.com', 'live.com', 'icloud.com', 'me.com', 'proton.me', 'protonmail.com', 'aol.com', 'mail.com', 'gmx.com', 'yandex.com', 'zoho.com'];

    public static function emailPribadi(string $email): bool
    {
        $host = strtolower(substr(strrchr($email, '@') ?: '', 1));
        return in_array($host, self::EMAIL_PRIBADI, true) || (bool) preg_match('/^(gmail|yahoo|ymail|outlook|hotmail|icloud|live)\./', $host);
    }

    /** "a.ac.id, B.ac.id ; c.edu" -> ['a.ac.id', 'b.ac.id', 'c.edu'] */
    public static function pecahDomain(?string $teks): array
    {
        $hasil = [];
        foreach (preg_split('/[\s,;]+/', strtolower((string) $teks)) as $d) {
            $d = ltrim(trim($d), '@.');
            if ($d !== '' && ! in_array($d, $hasil, true)) $hasil[] = $d;
        }
        return $hasil;
    }
}
