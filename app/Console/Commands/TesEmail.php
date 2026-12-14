<?php

namespace App\Console\Commands;

use App\Mail\KodeVerifikasiMail;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

/** Uji pengaturan SMTP di .env: php artisan sptjp:tes-email alamat@tujuan.com */
class TesEmail extends Command
{
    protected $signature = 'sptjp:tes-email {tujuan : Alamat email penerima}';
    protected $description = 'Kirim email uji (format email kode verifikasi) memakai pengaturan MAIL_* di .env';

    public function handle(): int
    {
        $tujuan = $this->argument('tujuan');
        $mailer = config('mail.default');
        $this->line("Mailer: {$mailer}" . ($mailer === 'smtp' ? ' (' . config('mail.mailers.smtp.host') . ':' . config('mail.mailers.smtp.port') . ')' : ''));
        if (in_array($mailer, ['log', 'array'], true)) {
            $this->warn("MAIL_MAILER={$mailer}: email TIDAK dikirim, hanya ditulis ke storage/logs/laravel.log. Ubah ke smtp untuk kirim sungguhan.");
        }
        try {
            $u = new User(['name' => 'Penguji', 'email' => $tujuan]);
            Mail::to($tujuan)->send(new KodeVerifikasiMail($u, '123456'));
        } catch (\Throwable $e) {
            $this->error('Gagal: ' . $e->getMessage());
            return self::FAILURE;
        }
        $this->info("Berhasil diserahkan ke mailer. Cek kotak masuk/spam {$tujuan}.");
        return self::SUCCESS;
    }
}
