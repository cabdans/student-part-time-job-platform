<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Riwayat pengajuan verifikasi awal & re-verifikasi per semester (K10, K12, K13).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('verifikasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->enum('jenis', ['awal', 're_verifikasi'])->default('awal');
            $table->foreignId('periode_semester_id')->nullable()->constrained('periode_semester')->nullOnDelete();
            $table->string('ktm_file')->nullable();
            $table->enum('jenis_bukti_aktif', ['krs', 'surat_aktif'])->nullable();
            $table->string('bukti_aktif_file')->nullable();
            $table->string('dokumen_legalitas_file')->nullable();
            $table->enum('status', ['pending', 'disetujui', 'ditolak'])->default('pending');
            $table->string('alasan_penolakan', 100)->nullable();
            $table->string('catatan', 300)->nullable();
            $table->foreignId('diperiksa_oleh')->nullable()->constrained('admin')->nullOnDelete();
            $table->timestamp('diajukan_pada');
            $table->timestamp('diputuskan_pada')->nullable();
            $table->timestamps();
            $table->index(['status', 'jenis']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('verifikasi');
    }
};
