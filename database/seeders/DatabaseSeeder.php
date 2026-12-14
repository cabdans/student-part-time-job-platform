<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Availability;
use App\Models\Employer;
use App\Models\JadwalLowongan;
use App\Models\Lamaran;
use App\Models\Lowongan;
use App\Models\Mahasiswa;
use App\Models\PerguruanTinggi;
use App\Models\PeriodeSemester;
use App\Models\User;
use App\Models\Verifikasi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

/**
 * Data dummy FIKTIF, konsisten dengan Bagian 16.4 dokumen spesifikasi.
 * Semua tanggal dihitung relatif terhadap hari ini supaya lowongan tidak langsung kedaluwarsa.
 * Kata sandi semua akun demo: password123
 * Daftar perguruan tinggi diisi oleh migrasi 2026_10_29_000100 (lihat App\Support\Kampus).
 * Email Employer/Admin memakai domain .test (domain khusus pengujian, tidak bisa menerima email sungguhan).
 */
class DatabaseSeeder extends Seeder
{
    private const SANDI = 'password123';
    private Carbon $hari;
    private PeriodeSemester $periode;
    private Admin $admin;

    public function run(): void
    {
        $this->hari = today();
        $this->periode();
        $pt = $this->perguruanTinggi();
        $this->admin = $this->buatAdmin();
        $mhs = $this->mahasiswa($pt);
        $emp = $this->employer();
        $low = $this->lowongan($emp);
        $this->lamaran($low, $mhs);
    }

    private function periode(): void
    {
        $t = $this->hari;
        // Ganjil: 1 Sep – akhir Feb; Genap: 1 Mar – 31 Agu.
        if ($t->month >= 9 || $t->month <= 2) {
            $awal = Carbon::create($t->month >= 9 ? $t->year : $t->year - 1, 9, 1);
            $nama = 'Semester Ganjil ' . $awal->year . '/' . ($awal->year + 1);
            $batas = Carbon::create($awal->year + 1, 3, 1)->subDay();
            $sebelum = ['Semester Genap ' . ($awal->year - 1) . '/' . $awal->year, Carbon::create($awal->year, 3, 1), Carbon::create($awal->year, 8, 31)];
        } else {
            $awal = Carbon::create($t->year, 3, 1);
            $nama = 'Semester Genap ' . ($t->year - 1) . '/' . $t->year;
            $batas = Carbon::create($t->year, 8, 31);
            $sebelum = ['Semester Ganjil ' . ($t->year - 1) . '/' . $t->year, Carbon::create($t->year - 1, 9, 1), Carbon::create($t->year, 3, 1)->subDay()];
        }
        PeriodeSemester::create(['nama' => $sebelum[0], 'tanggal_mulai' => $sebelum[1], 'batas_berlaku' => $sebelum[2], 'hari_pengingat' => 14, 'aktif' => false]);
        $this->periode = PeriodeSemester::create(['nama' => $nama, 'tanggal_mulai' => $awal, 'batas_berlaku' => $batas, 'hari_pengingat' => 14, 'aktif' => true]);
    }

    private function perguruanTinggi(): array
    {
        // Akun demo mahasiswa ditempatkan di Universitas Widyatama (kampus tim). Nama & NPM fiktif.
        $utama = PerguruanTinggi::firstOrCreate(['nama' => 'Universitas Widyatama'], ['singkatan' => 'UTama', 'jenis' => 'swasta', 'domain_email' => 'widyatama.ac.id']);
        return ['PT-01' => $utama, 'PT-02' => $utama];
    }

    private function user(string $nama, string $email, string $peran, string $status): User
    {
        return User::create(['name' => $nama, 'email' => $email, 'password' => self::SANDI, 'peran' => $peran,
            'status_akun' => $status, 'email_verified_at' => now()]);
    }

    private function simpanBerkas(string $sumber, string $folder): string
    {
        $tujuan = $folder . '/' . uniqid() . '-' . $sumber;
        Storage::disk('local')->put($tujuan, file_get_contents(__DIR__ . '/berkas/' . $sumber));
        return $tujuan;
    }

    private function buatAdmin(): Admin
    {
        $u = $this->user('Dimas Aditya', 'admin@sptjp.test', 'admin', 'terverifikasi');
        return Admin::create(['user_id' => $u->id, 'jabatan' => 'Admin platform']);
    }

    private function mahasiswa(array $pt): array
    {
        $avReza = ['selasa-sore', 'kamis-sore', 'senin-malam', 'rabu-malam', 'jumat-malam', 'sabtu-siang', 'sabtu-sore', 'minggu-siang', 'minggu-sore'];
        $data = [
            'M-01' => ['Reza Pratama', 'PT-01', 'reza.pratama@widyatama.ac.id', 'Sistem Informasi', 'S1', 7, 2022, '2210500127', '081200000127', 'terverifikasi', $avReza, 'Jadwal dapat berubah saat pekan UTS.', 'ktm-reza.png'],
            'M-02' => ['Nadia Putri', 'PT-02', 'nadia.putri@widyatama.ac.id', 'Desain Grafis', 'D4', 5, 2023, '3230100045', '081200000045', 'terverifikasi', ['selasa-sore', 'kamis-sore', 'sabtu-pagi'], null, 'ktm-nadia.png'],
            'M-03' => ['Fajar Hidayat', 'PT-01', 'fajar.hidayat@widyatama.ac.id', 'Teknik Informatika', 'S1', 3, 2024, '2410500311', '081200000311', 'pending', ['senin-malam', 'selasa-malam', 'rabu-malam', 'kamis-malam', 'jumat-malam'], null, 'ktm-fajar.png'],
            'M-04' => ['Sinta Maharani', 'PT-02', 'sinta.maharani@widyatama.ac.id', 'Akuntansi', 'D3', 5, 2023, '3220200078', '081200000078', 'kedaluwarsa', ['selasa-sore', 'kamis-siang'], null, 'ktm-sinta.png'],
            'M-05' => ['Bima Saputra', 'PT-01', 'bima.saputra@widyatama.ac.id', 'Manajemen', 'S1', 9, 2020, '2010500199', '081200000199', 'ditolak', [], null, 'ktm-bima.png'],
        ];
        $hasil = [];
        foreach ($data as $id => [$nama, $ptId, $email, $prodi, $jenjang, $sem, $angk, $npm, $telp, $status, $av, $cat, $ktm]) {
            $u = $this->user($nama, $email, 'mahasiswa', $status);
            $m = new Mahasiswa(['user_id' => $u->id, 'perguruan_tinggi_id' => $pt[$ptId]->id, 'program_studi' => $prodi, 'jenjang' => $jenjang,
                'semester' => $sem, 'tahun_angkatan' => $angk, 'telepon' => $telp, 'catatan_availability' => $cat]);
            $m->setNpm($npm);
            $m->berlaku_sampai = match ($status) {
                'terverifikasi' => $this->periode->batas_berlaku,
                'kedaluwarsa' => $this->periode->tanggal_mulai->copy()->subDay(),
                default => null,
            };
            $m->save();
            foreach ($av as $k) { [$h, $s] = explode('-', $k); Availability::create(['mahasiswa_id' => $m->id, 'hari' => $h, 'slot' => $s]); }

            $ktmFile = $this->simpanBerkas($ktm, 'verifikasi/ktm');
            $awal = [
                'user_id' => $u->id, 'jenis' => 'awal', 'ktm_file' => $ktmFile, 'jenis_bukti_aktif' => 'krs',
                'bukti_aktif_file' => $this->simpanBerkas($status === 'ditolak' ? 'krs-lama.pdf' : 'krs.pdf', 'verifikasi/bukti'),
            ];
            match ($status) {
                'terverifikasi' => Verifikasi::create($awal + ['periode_semester_id' => $this->periode->id, 'status' => 'disetujui', 'diperiksa_oleh' => $this->admin->id,
                    'diajukan_pada' => $this->periode->tanggal_mulai->copy()->addDays(2), 'diputuskan_pada' => $this->periode->tanggal_mulai->copy()->addDays(3)]),
                'pending' => Verifikasi::create($awal + ['periode_semester_id' => $this->periode->id, 'status' => 'pending', 'diajukan_pada' => now()->subDays(2)]),
                'ditolak' => Verifikasi::create($awal + ['periode_semester_id' => $this->periode->id, 'status' => 'ditolak', 'alasan_penolakan' => 'Bukti aktif bukan semester berjalan',
                    'diperiksa_oleh' => $this->admin->id, 'diajukan_pada' => now()->subDays(20), 'diputuskan_pada' => now()->subDays(19)]),
                'kedaluwarsa' => Verifikasi::create($awal + ['periode_semester_id' => null, 'status' => 'disetujui', 'diperiksa_oleh' => $this->admin->id,
                    'diajukan_pada' => $this->periode->tanggal_mulai->copy()->subMonths(5), 'diputuskan_pada' => $this->periode->tanggal_mulai->copy()->subMonths(5)->addDay()]),
            };
            if ($status === 'kedaluwarsa') {
                Verifikasi::create(['user_id' => $u->id, 'jenis' => 're_verifikasi', 'periode_semester_id' => $this->periode->id, 'jenis_bukti_aktif' => 'surat_aktif',
                    'bukti_aktif_file' => $this->simpanBerkas('surat-aktif.pdf', 'verifikasi/bukti'), 'status' => 'pending', 'diajukan_pada' => now()->subDays(3)]);
            }
            $hasil[$id] = $m;
        }
        return $hasil;
    }

    private function employer(): array
    {
        $data = [
            'E-01' => ['Lulu Chandra', 'lulu.chandra@bimbelcerdasprima.test', 'perusahaan', 'Bimbel Cerdas Prima', 'HR Officer', 'Bandung', 'Jl. Tubagus Ismail, Coblong, Bandung', '0000000000013', 'terverifikasi', 75],
            'E-02' => ['Dewi Anggraini', 'dewi@rupakreatif.test', 'umkm', 'CV Rupa Kreatif Nusantara', 'Pemilik', 'Bandung', 'Jl. Merdeka, Sumur Bandung, Bandung', '0000000000021', 'terverifikasi', 110],
            'E-03' => ['Yoga Prasetyo', 'yoga@kopilereng.test', 'umkm', 'Kedai Kopi Lereng', 'Pemilik', 'Bandung', 'Jl. Lengkong Kecil, Lengkong, Bandung', '0000000000035', 'terverifikasi', 65],
            'E-04' => ['Hendra Gunawan', 'hendra@datarapi.test', 'perusahaan', 'PT Data Rapi Indonesia', 'Manajer Operasional', 'Cimahi', 'Jl. Amir Machmud, Cimahi Tengah, Cimahi', '0000000000048', 'terverifikasi', 130],
            'E-05' => ['Kevin Wijaya', 'kevin@ruangtumbuh.test', 'startup', 'Ruang Tumbuh Labs', 'CTO', 'Jakarta', 'Kawasan Sudirman, Jakarta Pusat', '0000000000052', 'terverifikasi', 50],
            'E-06' => ['Rina Septiani', 'rina@gemilangacara.test', 'umkm', 'Gemilang Acara EO', 'Koordinator', 'Bandung', 'Jl. Asia Afrika, Sumur Bandung, Bandung', '0000000000066', 'terverifikasi', 55],
            'E-07' => ['Ratna Wulandari', 'ratna@tokokueratna.test', 'perorangan', 'Toko Kue Bu Ratna', null, 'Bandung', 'Antapani, Bandung', null, 'pending', null],
            'E-08' => ['Taufik Ramadhan', 'taufik@arahdata.test', 'startup', 'Arah Data Riset', 'Peneliti', 'Bandung', 'Jl. Ir. H. Juanda (Dago), Coblong, Bandung', '0000000000080', 'terverifikasi', 40],
            'E-09' => ['Joko Santoso', 'joko@pameranniaga.test', 'umkm', 'Pameran Niaga Jaya', 'Pemilik', 'Bandung', 'Jl. Braga, Sumur Bandung, Bandung', '0000000000099', 'terverifikasi', 35],
        ];
        $hasil = [];
        $no = 501;
        foreach ($data as $id => [$pj, $email, $tipe, $usaha, $jab, $kota, $alamat, $nib, $status, $hariVerif]) {
            $u = $this->user($pj, $email, 'employer', $status);
            $e = Employer::create(['user_id' => $u->id, 'tipe' => $tipe, 'nama_usaha' => $usaha, 'jabatan' => $jab, 'telepon' => '0812000' . str_pad((string) $no++, 5, '0', STR_PAD_LEFT),
                'kota' => $kota, 'alamat' => $alamat, 'nib' => $nib, 'situs_web' => null,
                'deskripsi_kebutuhan' => $tipe === 'perorangan' ? 'Butuh admin media sosial untuk toko kue rumahan.' : null,
                'terverifikasi_pada' => $hariVerif ? now()->subDays($hariVerif) : null]);
            Verifikasi::create(['user_id' => $u->id, 'jenis' => 'awal', 'dokumen_legalitas_file' => $this->simpanBerkas('legalitas.pdf', 'verifikasi/legalitas'),
                'status' => $status === 'pending' ? 'pending' : 'disetujui', 'diperiksa_oleh' => $status === 'pending' ? null : $this->admin->id,
                'diajukan_pada' => $hariVerif ? now()->subDays($hariVerif + 1) : now()->subDay(), 'diputuskan_pada' => $hariVerif ? now()->subDays($hariVerif) : null]);
            $hasil[$id] = $e;
        }
        return $hasil;
    }

    private function lowongan(array $e): array
    {
        $d = fn (int $n) => $this->hari->copy()->addDays($n);
        $L = [
            'L-001' => ['E-01', 'Tutor Matematika SMP', 'part_time', 'onsite', 'Bandung', 'Coblong', 'Jl. Tubagus Ismail, Coblong, Bandung', ['selasa-sore', 'kamis-sore'], false, 3, 'bulan', 8, 50000, null, 'jam',
                "Mengajar matematika kelas 7–9 dalam kelompok kecil (maks. 6 siswa).\nMenyiapkan latihan soal mingguan.\nMelaporkan perkembangan siswa setiap akhir bulan.",
                "Mahasiswa aktif semester 3 ke atas.\nMenguasai matematika SMP.\nKomunikatif dan sabar menghadapi siswa.", ['S1', 'D4'], 21, -3, 'publik'],
            'L-002' => ['E-02', 'Desainer Grafis Konten Media Sosial', 'freelance_proyek', 'remote', 'Bandung', null, null, [], true, 1, 'bulan', 10, 1500000, null, 'proyek',
                "Membuat 12 desain feed dan 8 story Instagram untuk tiga klien UMKM.\nMengikuti panduan merek yang diberikan.\nMelakukan revisi maksimal dua kali per desain.",
                "Menguasai Figma atau Canva Pro.\nMelampirkan portofolio desain media sosial.\nDapat bekerja dengan tenggat mingguan.", null, 15, -5, 'publik'],
            'L-003' => ['E-03', 'Barista Akhir Pekan', 'part_time', 'onsite', 'Bandung', 'Lengkong', 'Jl. Lengkong Kecil, Lengkong, Bandung', ['sabtu-siang', 'sabtu-sore', 'minggu-siang', 'minggu-sore'], false, 3, 'bulan', 16, 20000, null, 'jam',
                "Menyiapkan minuman kopi dan nonkopi sesuai resep.\nMelayani pesanan di kasir.\nMenjaga kebersihan area bar.",
                "Tidak wajib berpengalaman; pelatihan diberikan pada minggu pertama.\nRamah dan teliti.\nBersedia bekerja setiap akhir pekan.", null, 20, -2, 'publik'],
            'L-004' => ['E-04', 'Staf Data Entry Inventaris', 'part_time', 'hybrid', 'Cimahi', 'Cimahi Tengah', 'Jl. Amir Machmud, Cimahi Tengah, Cimahi', ['senin-malam', 'rabu-malam', 'jumat-malam'], false, 2, 'bulan', 9, 1200000, null, 'bulan',
                "Memasukkan data stok barang dari formulir fisik ke spreadsheet.\nMemeriksa ulang data ganda atau tidak lengkap.\nSatu kali per minggu hadir ke gudang Cimahi.",
                "Teliti dan cepat mengetik.\nMenguasai Microsoft Excel atau Google Sheets.\nMemiliki laptop sendiri.", null, 18, -8, 'publik'],
            'L-005' => ['E-05', 'Front-end Developer Landing Page', 'freelance_proyek', 'remote', 'Jakarta', null, null, [], true, 6, 'minggu', 12, 3000000, 3500000, 'proyek',
                "Membangun landing page responsif dari desain Figma.\nMengintegrasikan formulir pendaftaran ke API yang sudah tersedia.\nMenulis dokumentasi singkat cara deploy.",
                "Menguasai HTML, CSS, dan JavaScript.\nPernah membuat minimal satu situs responsif.\nTerbiasa memakai Git.", ['D3', 'D4', 'S1'], 28, -1, 'publik'],
            'L-006' => ['E-06', 'Crew Event Festival Kampus', 'part_time', 'onsite', 'Bandung', 'Sumur Bandung', 'Jl. Asia Afrika, Sumur Bandung, Bandung', ['sabtu-pagi', 'sabtu-siang', 'minggu-pagi', 'minggu-siang'], false, 2, 'hari', 16, 150000, null, 'hari',
                "Mengatur alur pengunjung di area panggung.\nMembantu registrasi peserta.\nMenyiapkan dan merapikan perlengkapan acara.",
                "Sehat dan siap bekerja di luar ruangan.\nBersedia mengikuti briefing Jumat malam (daring).\nPengalaman kepanitiaan menjadi nilai tambah.", null, 10, -4, 'publik'],
            'L-007' => ['E-07', 'Admin Media Sosial Toko Kue', 'part_time', 'remote', 'Bandung', null, null, ['senin-malam', 'selasa-malam', 'rabu-malam', 'kamis-malam', 'jumat-malam'], false, 3, 'bulan', 10, 800000, null, 'bulan',
                "Membalas pesan pelanggan di Instagram dan WhatsApp Business.\nMengunggah dua konten per minggu.", "Aktif di media sosial.\nTeliti dalam mencatat pesanan.", null, 35, -1, 'draft'],
            'L-008' => ['E-08', 'Enumerator Survei Lapangan', 'freelance_proyek', 'onsite', 'Bandung', 'Coblong', 'Kawasan Dago, Bandung', ['sabtu-pagi', 'sabtu-siang'], false, 2, 'minggu', 8, 100000, null, 'hari',
                "Mewawancarai responden UMKM dengan kuesioner digital.\nMengunggah hasil wawancara setiap hari.", "Komunikatif.\nMemiliki ponsel Android.\nBersedia berkeliling di area Dago.", null, 22, -1, 'menunggu_moderasi'],
            'L-009' => ['E-09', 'Penjaga Booth Pameran', 'part_time', 'onsite', 'Bandung', 'Sumur Bandung', 'Area pameran Jl. Braga, Bandung', ['jumat-siang', 'jumat-sore', 'sabtu-siang', 'sabtu-sore', 'minggu-siang', 'minggu-sore'], false, 1, 'minggu', 24, 120000, null, 'hari',
                "Menjaga booth dan menjelaskan produk kepada pengunjung.\nPelamar wajib membayar biaya pendaftaran Rp50.000 untuk seragam.", "Berpenampilan rapi.\nKomunikatif.", null, 12, -6, 'ditolak'],
            'L-010' => ['E-01', 'Tutor Bahasa Inggris SD', 'part_time', 'onsite', 'Bandung', 'Coblong', 'Jl. Tubagus Ismail, Coblong, Bandung', ['rabu-sore'], false, 2, 'bulan', 4, 45000, null, 'jam',
                "Mengajar bahasa Inggris dasar kelas 4–6.\nMenyiapkan permainan edukatif.", "Mahasiswa aktif.\nNilai bahasa Inggris baik.", null, -10, -40, 'ditutup'],
            'L-011' => ['E-01', 'Admin Pendaftaran Siswa', 'part_time', 'onsite', 'Bandung', 'Coblong', 'Jl. Tubagus Ismail, Coblong, Bandung', ['senin-siang', 'rabu-siang'], false, 2, 'bulan', 8, 40000, null, 'jam',
                "Melayani pendaftaran siswa baru di meja depan.\nMencatat data pendaftar ke sistem.", null, null, 30, -1, 'draft'],
            'L-012' => ['E-01', 'Tutor Fisika SMA', 'part_time', 'onsite', 'Bandung', 'Coblong', 'Jl. Tubagus Ismail, Coblong, Bandung', ['senin-sore', 'kamis-sore'], false, 3, 'bulan', 8, 55000, null, 'jam',
                "Mengajar fisika kelas 10–12.\nMenyusun ringkasan materi per bab.", "Mahasiswa aktif semester 3 ke atas.\nMenguasai fisika SMA.", null, 26, 0, 'menunggu_moderasi'],
            'L-013' => ['E-01', 'Pengajar Kelas Persiapan UTBK', 'part_time', 'hybrid', 'Bandung', 'Coblong', 'Jl. Tubagus Ismail, Coblong, Bandung', ['sabtu-pagi'], false, 4, 'bulan', 4, 60000, null, 'jam',
                "Mengajar kelas persiapan UTBK.", "Pernah lolos UTBK.", null, 40, -7, 'ditolak'],
        ];
        $alasan = ['L-009' => 'Indikasi penipuan atau meminta biaya dari pelamar', 'L-013' => 'Informasi tidak lengkap/tidak konsisten: job desk terlalu singkat'];
        $hasil = [];
        foreach ($L as $id => [$eid, $pos, $jenis, $sistem, $kota, $area, $alamat, $jadwal, $flex, $dn, $ds, $beban, $gmin, $gmax, $sat, $jd, $kr, $jenjang, $batas, $tayang, $status]) {
            $l = new Lowongan(['posisi' => $pos, 'job_desk' => $jd, 'jenis_kerja' => $jenis, 'sistem_kerja' => $sistem, 'kota' => $kota, 'area' => $area,
                'alamat_kerja' => $alamat, 'jadwal_fleksibel' => $flex, 'durasi_nilai' => $dn, 'durasi_satuan' => $ds, 'beban_kerja_jam_minggu' => $beban,
                'gaji_min' => $gmin, 'gaji_maks' => $gmax, 'satuan_gaji' => $sat, 'kriteria' => $kr, 'jenjang_diterima' => $jenjang, 'batas_lamaran' => $d($batas)]);
            $l->employer_id = $e[$eid]->id;
            $l->status = $status;
            $waktu = $this->hari->copy()->addDays($tayang)->setTime(9, 0);
            $l->created_at = $waktu; $l->updated_at = $waktu;
            if (in_array($status, ['publik', 'ditutup', 'ditolak'])) { $l->dimoderasi_oleh = $this->admin->id; $l->dimoderasi_pada = $waktu; }
            if (in_array($status, ['publik', 'ditutup'])) $l->dipublikasikan_pada = $waktu;
            if (isset($alasan[$id])) $l->alasan_penolakan = $alasan[$id];
            $l->save();
            foreach ($jadwal as $k) { [$h, $s] = explode('-', $k); JadwalLowongan::create(['lowongan_id' => $l->id, 'hari' => $h, 'slot' => $s]); }
            $hasil[$id] = $l;
        }
        return $hasil;
    }

    private function lamaran(array $l, array $m): void
    {
        $data = [
            ['L-001', 'M-01', 'ditinjau', 2, 'Saya mahasiswa Sistem Informasi semester 7 dengan pengalaman dua tahun mengajar les privat matematika SMP. Selasa dan Kamis sore kosong sepanjang semester ini.', 'https://portofolio.sptjp.test/reza', true],
            ['L-004', 'M-01', 'dikirim', 1, 'Terbiasa mengolah data di Google Sheets untuk organisasi himpunan. Malam hari Senin, Rabu, dan Jumat selalu kosong.', null, false],
            ['L-002', 'M-02', 'diterima', 4, 'Portofolio desain feed untuk dua UMKM kuliner sudah saya lampirkan. Biasa memakai Figma untuk desain konten mingguan.', 'https://portofolio.sptjp.test/nadia', true],
            ['L-001', 'M-02', 'dikirim', 1, 'Pernah menjadi asisten pengajar matematika di bimbel kampus selama satu semester dan terbiasa membuat latihan soal.', null, true],
            ['L-001', 'M-04', 'dikirim', 30, 'Saya menguasai matematika dasar dan terbiasa mengajar adik kelas di organisasi kampus setiap Selasa sore.', null, false],
        ];
        foreach ($data as [$lid, $mid, $status, $hari, $pesan, $porto, $cv]) {
            Lamaran::create(['lowongan_id' => $l[$lid]->id, 'mahasiswa_id' => $m[$mid]->id, 'pesan' => $pesan, 'tautan_portofolio' => $porto,
                'cv_file' => $cv ? $this->simpanBerkas('cv.pdf', 'lamaran/cv') : null, 'status' => $status, 'dikirim_pada' => now()->subDays($hari)]);
        }
    }
}
