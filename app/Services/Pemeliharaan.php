<?php

namespace App\Services;

use App\Models\Lowongan;
use App\Models\User;
use Illuminate\Support\Carbon;

/** Pemeriksaan harian (BR-08, BR-17): verifikasi Mahasiswa kedaluwarsa & lowongan yang lewat batas lamaran. */
class Pemeliharaan
{
    /** @return array{mahasiswa:int, lowongan:int} */
    public static function jalankan(?Carbon $tanggal = null): array
    {
        $tgl = ($tanggal ?? today())->toDateString();
        $mhs = User::where('peran', 'mahasiswa')->where('status_akun', 'terverifikasi')
            ->whereHas('mahasiswa', fn ($q) => $q->whereDate('berlaku_sampai', '<', $tgl))
            ->update(['status_akun' => 'kedaluwarsa']);
        $low = Lowongan::where('status', 'publik')->whereDate('batas_lamaran', '<', $tgl)->update(['status' => 'ditutup']);
        return ['mahasiswa' => $mhs, 'lowongan' => $low];
    }

    /** Pemeriksaan ringan per permintaan, supaya K13 tetap berjalan walau scheduler tidak aktif. */
    public static function cekMahasiswa(User $user): void
    {
        if ($user->status_akun === 'terverifikasi' && $user->mahasiswa?->berlaku_sampai?->lt(today())) {
            $user->forceFill(['status_akun' => 'kedaluwarsa'])->save();
        }
    }
}
