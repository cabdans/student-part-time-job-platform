<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Lowongan (K7, K8, K14, US3), jadwal per slot, dan lamaran (K6, K9).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lowongan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employer_id')->constrained('employer')->cascadeOnDelete();
            $table->string('posisi', 80)->nullable();
            $table->text('job_desk')->nullable();
            $table->enum('jenis_kerja', ['part_time', 'freelance_proyek'])->nullable();
            $table->enum('sistem_kerja', ['onsite', 'hybrid', 'remote'])->nullable();
            $table->string('kota', 50)->nullable();
            $table->string('area', 60)->nullable();
            $table->string('alamat_kerja', 150)->nullable();
            $table->boolean('jadwal_fleksibel')->default(false);
            $table->unsignedSmallInteger('durasi_nilai')->nullable();
            $table->enum('durasi_satuan', ['hari', 'minggu', 'bulan'])->nullable();
            $table->unsignedTinyInteger('beban_kerja_jam_minggu')->nullable();
            $table->unsignedInteger('gaji_min')->nullable();
            $table->unsignedInteger('gaji_maks')->nullable();
            $table->enum('satuan_gaji', ['jam', 'hari', 'bulan', 'proyek'])->nullable();
            $table->text('kriteria')->nullable();
            $table->json('jenjang_diterima')->nullable();
            $table->date('batas_lamaran')->nullable();
            $table->enum('status', ['draft', 'menunggu_moderasi', 'publik', 'ditolak', 'ditutup'])->default('draft');
            $table->string('alasan_penolakan', 300)->nullable();
            $table->foreignId('dimoderasi_oleh')->nullable()->constrained('admin')->nullOnDelete();
            $table->timestamp('dimoderasi_pada')->nullable();
            $table->timestamp('dipublikasikan_pada')->nullable();
            $table->timestamps();
            $table->index(['status', 'batas_lamaran']);
        });

        Schema::create('jadwal_lowongan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lowongan_id')->constrained('lowongan')->cascadeOnDelete();
            $table->enum('hari', ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu']);
            $table->enum('slot', ['pagi', 'siang', 'sore', 'malam']);
            $table->unique(['lowongan_id', 'hari', 'slot']);
        });

        Schema::create('lamaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lowongan_id')->constrained('lowongan')->cascadeOnDelete();
            $table->foreignId('mahasiswa_id')->constrained('mahasiswa')->cascadeOnDelete();
            $table->text('pesan');
            $table->string('tautan_portofolio')->nullable();
            $table->string('cv_file')->nullable();
            $table->enum('status', ['dikirim', 'ditinjau', 'diterima', 'ditolak'])->default('dikirim');
            $table->string('catatan_employer', 300)->nullable();
            $table->timestamp('dikirim_pada');
            $table->timestamps();
            $table->unique(['lowongan_id', 'mahasiswa_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lamaran');
        Schema::dropIfExists('jadwal_lowongan');
        Schema::dropIfExists('lowongan');
    }
};
