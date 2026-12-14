<?php

namespace App\Console\Commands;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

/** Membuat akun Admin baru: php artisan sptjp:buat-admin */
class BuatAdmin extends Command
{
    protected $signature = 'sptjp:buat-admin {--nama= : Nama tampilan} {--email= : Email login} {--sandi= : Kata sandi (kosongkan untuk diketik tersembunyi)} {--jabatan=Admin platform}';
    protected $description = 'Buat akun Admin baru (kata sandi diketik tersembunyi)';

    public function handle(): int
    {
        $nama = $this->option('nama') ?: $this->ask('Nama admin', 'KingCahya');
        $email = strtolower(trim($this->option('email') ?: $this->ask('Email login')));
        $sandi = $this->option('sandi') ?: $this->secret('Kata sandi (min. 8 karakter, huruf + angka; tidak tampil saat diketik)');
        $ulang = $this->option('sandi') ?: $this->secret('Ulangi kata sandi');

        $v = Validator::make(compact('nama', 'email', 'sandi'), [
            'nama' => 'required|string|min:3|max:100',
            'email' => 'required|email|max:255|unique:users,email',
            'sandi' => ['required', 'string', 'min:8', 'regex:/[A-Za-z]/', 'regex:/\d/'],
        ], ['email.unique' => 'Email ini sudah terdaftar.', 'sandi.regex' => 'Kata sandi harus memuat huruf dan angka.']);
        if ($v->fails()) { foreach ($v->errors()->all() as $e) $this->error($e); return self::FAILURE; }
        if ($sandi !== $ulang) { $this->error('Konfirmasi kata sandi tidak sama.'); return self::FAILURE; }

        DB::transaction(function () use ($nama, $email, $sandi) {
            $u = User::create(['name' => $nama, 'email' => $email, 'password' => $sandi, 'peran' => 'admin', 'status_akun' => 'terverifikasi']);
            $u->forceFill(['email_verified_at' => now()])->save();
            Admin::create(['user_id' => $u->id, 'jabatan' => $this->option('jabatan')]);
        });
        $this->info("Admin {$nama} <{$email}> dibuat. Masuk di /masuk.");
        return self::SUCCESS;
    }
}
