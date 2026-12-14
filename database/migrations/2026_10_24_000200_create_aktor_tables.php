<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Spesialisasi User: Mahasiswa, Employer, Admin (relasi 1 : 0..1).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mahasiswa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->foreignId('perguruan_tinggi_id')->constrained('perguruan_tinggi');
            $table->text('npm')->nullable()->comment('Terenkripsi (UU PDP); hanya Admin yang melihat utuh');
            $table->char('npm_hash', 64)->nullable()->comment('HMAC NPM untuk cek duplikasi tanpa membuka NPM');
            $table->string('program_studi', 100)->nullable();
            $table->enum('jenjang', ['D3', 'D4', 'S1'])->nullable();
            $table->unsignedTinyInteger('semester')->nullable();
            $table->year('tahun_angkatan')->nullable();
            $table->string('telepon', 15)->nullable();
            $table->date('berlaku_sampai')->nullable();
            $table->string('catatan_availability', 200)->nullable();
            $table->timestamps();
            $table->unique(['perguruan_tinggi_id', 'npm_hash']);
        });

        Schema::create('employer', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->enum('tipe', ['umkm', 'startup', 'perusahaan', 'perorangan']);
            $table->string('nama_usaha', 100)->nullable();
            $table->string('jabatan', 50)->nullable();
            $table->string('telepon', 15);
            $table->string('kota', 50);
            $table->string('alamat', 300)->nullable();
            $table->char('nib', 13)->nullable();
            $table->string('situs_web')->nullable();
            $table->string('deskripsi_kebutuhan', 300)->nullable();
            $table->timestamp('terverifikasi_pada')->nullable();
            $table->timestamps();
        });

        Schema::create('admin', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('jabatan', 50)->nullable();
            $table->timestamps();
        });

        Schema::create('availability', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('mahasiswa')->cascadeOnDelete();
            $table->enum('hari', ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu']);
            $table->enum('slot', ['pagi', 'siang', 'sore', 'malam']);
            $table->unique(['mahasiswa_id', 'hari', 'slot']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('availability');
        Schema::dropIfExists('admin');
        Schema::dropIfExists('employer');
        Schema::dropIfExists('mahasiswa');
    }
};
