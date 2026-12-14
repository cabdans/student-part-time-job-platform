<?php

namespace App\Console\Commands;

use App\Services\Pemeliharaan;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class CekKedaluwarsa extends Command
{
    protected $signature = 'sptjp:cek-kedaluwarsa {--tanggal= : Tanggal pemeriksaan (YYYY-MM-DD), bawaan hari ini}';
    protected $description = 'Ubah verifikasi Mahasiswa yang lewat masa berlaku menjadi Kedaluwarsa dan tutup lowongan yang lewat batas lamaran';

    public function handle(): int
    {
        $tgl = $this->option('tanggal') ? Carbon::parse($this->option('tanggal')) : null;
        $hasil = Pemeliharaan::jalankan($tgl);
        $this->info("Selesai: {$hasil['mahasiswa']} akun menjadi Kedaluwarsa, {$hasil['lowongan']} lowongan ditutup.");
        return self::SUCCESS;
    }
}
