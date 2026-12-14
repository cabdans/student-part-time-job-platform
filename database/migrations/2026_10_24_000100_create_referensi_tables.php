<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// [ASUMSI] Tabel pendukung: daftar perguruan tinggi (validasi domain email, K1) dan periode semester (masa berlaku verifikasi, K12).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perguruan_tinggi', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 150);
            $table->string('domain_email', 100)->comment('Domain email kampus, mis. widyatama.ac.id');
            $table->timestamps();
        });

        Schema::create('periode_semester', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 50);
            $table->date('tanggal_mulai');
            $table->date('batas_berlaku');
            $table->unsignedTinyInteger('hari_pengingat')->default(14);
            $table->boolean('aktif')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('periode_semester');
        Schema::dropIfExists('perguruan_tinggi');
    }
};
