<?php

use App\Support\Kampus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

/**
 * Revisi 1
 * - perguruan_tinggi: kolom singkatan & jenis (negeri/swasta), domain_email bisa lebih dari satu (dipisah koma).
 * - Isi 10 PTN + 10 PTS populer + Universitas Widyatama.
 * - Hapus kampus fiktif "Contoh" dan ganti data demo lama (email, alamat, berkas) TANPA menghapus akun yang sudah dibuat.
 */
return new class extends Migration
{
    private const EMAIL_LAMA = [
        'reza.pratama@mhs.kampus-contoh.ac.id' => 'reza.pratama@widyatama.ac.id',
        'fajar.hidayat@mhs.kampus-contoh.ac.id' => 'fajar.hidayat@widyatama.ac.id',
        'bima.saputra@mhs.kampus-contoh.ac.id' => 'bima.saputra@widyatama.ac.id',
        'nadia.putri@student.poltek-contoh.ac.id' => 'nadia.putri@widyatama.ac.id',
        'sinta.m@student.poltek-contoh.ac.id' => 'sinta.maharani@widyatama.ac.id',
        'admin@platform-contoh.id' => 'admin@sptjp.test',
        'lulu.chandra@bimbel-contoh.id' => 'lulu.chandra@bimbelcerdasprima.test',
        'dewi@rupakreatif-contoh.id' => 'dewi@rupakreatif.test',
        'yoga@kopilereng-contoh.id' => 'yoga@kopilereng.test',
        'hendra@datarapi-contoh.id' => 'hendra@datarapi.test',
        'kevin@ruangtumbuh-contoh.id' => 'kevin@ruangtumbuh.test',
        'rina@gemilangeo-contoh.id' => 'rina@gemilangacara.test',
        'ratna.kue@contoh-mail.id' => 'ratna@tokokueratna.test',
        'taufik@arahdata-contoh.id' => 'taufik@arahdata.test',
        'joko@pameran-contoh.id' => 'joko@pameranniaga.test',
    ];

    private const ALAMAT_LAMA = [
        'Jl. Contoh Raya No. 10, Coblong, Bandung' => 'Jl. Tubagus Ismail, Coblong, Bandung',
        'Jl. Contoh Merdeka No. 21, Bandung' => 'Jl. Merdeka, Sumur Bandung, Bandung',
        'Jl. Contoh Lengkong No. 5, Bandung' => 'Jl. Lengkong Kecil, Lengkong, Bandung',
        'Jl. Contoh Industri No. 8, Cimahi' => 'Jl. Amir Machmud, Cimahi Tengah, Cimahi',
        'Jl. Contoh Sudirman No. 1, Jakarta' => 'Kawasan Sudirman, Jakarta Pusat',
        'Jl. Contoh Asia Afrika No. 30, Bandung' => 'Jl. Asia Afrika, Sumur Bandung, Bandung',
        'Jl. Contoh Melati No. 4, Bandung' => 'Antapani, Bandung',
        'Jl. Contoh Dago No. 77, Bandung' => 'Jl. Ir. H. Juanda (Dago), Coblong, Bandung',
        'Jl. Contoh Braga No. 9, Bandung' => 'Jl. Braga, Sumur Bandung, Bandung',
        'Gedung Pameran Contoh, Bandung' => 'Area pameran Jl. Braga, Bandung',
    ];

    public function up(): void
    {
        Schema::table('perguruan_tinggi', function (Blueprint $table) {
            $table->string('singkatan', 30)->nullable()->after('nama');
            $table->string('jenis', 10)->default('swasta')->after('singkatan')->comment('negeri | swasta');
            $table->string('domain_email', 255)->comment('Satu atau lebih domain resmi kampus, dipisah koma; subdomain ikut diterima')->change();
        });

        $sekarang = now();
        foreach (Kampus::DAFTAR as [$nama, $singkat, $jenis, $domain]) {
            $ada = DB::table('perguruan_tinggi')->where('nama', $nama)->first();
            $isi = ['singkatan' => $singkat, 'jenis' => $jenis, 'domain_email' => $domain, 'updated_at' => $sekarang];
            $ada ? DB::table('perguruan_tinggi')->where('id', $ada->id)->update($isi)
                 : DB::table('perguruan_tinggi')->insert($isi + ['nama' => $nama, 'created_at' => $sekarang]);
        }

        $this->hapusKampusContoh();
        $this->gantiDataDemo();
    }

    /** Pindahkan mahasiswa dari kampus fiktif ke Universitas Widyatama, lalu hapus kampus fiktif. */
    private function hapusKampusContoh(): void
    {
        $contoh = DB::table('perguruan_tinggi')->where('domain_email', 'like', '%-contoh.%')->orWhere('nama', 'like', '%Contoh%')->pluck('id');
        if ($contoh->isEmpty()) return;
        $tujuan = DB::table('perguruan_tinggi')->where('nama', 'Universitas Widyatama')->value('id');
        foreach (DB::table('mahasiswa')->whereIn('perguruan_tinggi_id', $contoh)->get() as $m) {
            $bentrok = $m->npm_hash && DB::table('mahasiswa')->where('perguruan_tinggi_id', $tujuan)->where('npm_hash', $m->npm_hash)->exists();
            if (! $bentrok) DB::table('mahasiswa')->where('id', $m->id)->update(['perguruan_tinggi_id' => $tujuan]);
        }
        foreach ($contoh as $id) {
            if (! DB::table('mahasiswa')->where('perguruan_tinggi_id', $id)->exists()) DB::table('perguruan_tinggi')->where('id', $id)->delete();
        }
    }

    private function gantiDataDemo(): void
    {
        foreach (self::EMAIL_LAMA as $lama => $baru) {
            if (! DB::table('users')->where('email', $baru)->exists()) DB::table('users')->where('email', $lama)->update(['email' => $baru]);
        }
        foreach (self::ALAMAT_LAMA as $lama => $baru) {
            DB::table('employer')->where('alamat', $lama)->update(['alamat' => $baru]);
            DB::table('lowongan')->where('alamat_kerja', $lama)->update(['alamat_kerja' => $baru]);
        }
        DB::table('lamaran')->where('tautan_portofolio', 'like', 'https://portofolio-contoh.dev/%')
            ->update(['tautan_portofolio' => DB::raw("REPLACE(tautan_portofolio, 'https://portofolio-contoh.dev/', 'https://portofolio.sptjp.test/')")]);

        // Berkas contoh lama (header "Universitas Contoh") diganti berkas demo baru yang netral.
        $sumber = database_path('seeders/berkas');
        $kolom = [['verifikasi', 'ktm_file'], ['verifikasi', 'bukti_aktif_file'], ['verifikasi', 'dokumen_legalitas_file'], ['lamaran', 'cv_file']];
        foreach ($kolom as [$tabel, $k]) {
            foreach (DB::table($tabel)->whereNotNull($k)->pluck($k) as $path) {
                if (! preg_match('/^[0-9a-f]{13}-((ktm-[a-z]+\.png)|krs\.pdf|krs-lama\.pdf|surat-aktif\.pdf|legalitas\.pdf|cv\.pdf)$/', basename($path), $m)) continue;
                if (is_file("$sumber/{$m[1]}") && Storage::disk('local')->exists($path)) Storage::disk('local')->put($path, file_get_contents("$sumber/{$m[1]}"));
            }
        }
    }

    public function down(): void
    {
        Schema::table('perguruan_tinggi', function (Blueprint $table) {
            $table->dropColumn(['singkatan', 'jenis']);
        });
    }
};
