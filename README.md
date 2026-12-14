# Student Part-Time Job Platform

Platform kerja part-time dan proyek pendek **khusus mahasiswa aktif**. Dibangun dengan **Laravel 12 + MySQL** untuk tugas Pemrograman Web Lanjut, Program Studi Sistem Informasi, Universitas Widyatama.

Kelompok: Agung Sinatrya (Ketua) · Risa Krista Bella · Eddzel Vito Nabila · Cahya Abdan Syakir

Semua akun, usaha, dan dokumen demo di dalam aplikasi ini **fiktif**. Daftar perguruan tinggi memakai kampus sungguhan (lihat bagian 4).

---

## 1. Kebutuhan

| Komponen | Versi |
|---|---|
| PHP | 8.2 atau lebih baru (XAMPP 8.2.x sudah cukup) |
| Database | MySQL 5.7+ / MariaDB 10.3+ (MariaDB bawaan XAMPP bisa dipakai) |
| Ekstensi PHP | `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `ctype`, `tokenizer` |
| Composer | **Tidak wajib** — folder `vendor/` sudah disertakan |
| Node.js/npm | Tidak dipakai |

> Di XAMPP, buka `C:\xampp\php\php.ini` dan pastikan baris `extension=fileinfo` dan `extension=pdo_mysql` **tidak** diawali titik koma (`;`). Restart Apache/terminal setelah mengubahnya.

## 2. Cara menjalankan (Windows + XAMPP)

### Cara cepat
1. Ekstrak folder ini, misalnya ke `C:\xampp\htdocs\student-part-time-job-platform`.
2. Buka **XAMPP Control Panel** → klik **Start** pada **MySQL**.
3. Buka phpMyAdmin (`http://localhost/phpmyadmin`) → **New** → buat database **`sptjp`** dengan collation **`utf8mb4_unicode_ci`**.
4. Klik dua kali **`setup.bat`**. Skrip ini menyiapkan tabel + data demo, lalu menjalankan server.
5. Buka **http://127.0.0.1:8000**.

Untuk menjalankan lagi di hari lain cukup klik **`jalankan.bat`** (data tidak direset).

**Sudah pernah setup lalu dapat file versi baru?** Jangan jalankan `setup.bat` lagi (itu menghapus data). Cukup:
```bat
php artisan migrate
php artisan optimize:clear
```
`migrate` hanya menjalankan perubahan yang belum ada; akun yang sudah dibuat tetap tersimpan.

### Cara manual (terminal)
```bat
cd C:\xampp\htdocs\student-part-time-job-platform
php artisan migrate:fresh --seed
php artisan serve
```
Kalau perintah `php` tidak dikenali, ganti dengan `C:\xampp\php\php.exe`.

### Alternatif: impor file SQL
File **`database/sptjp.sql`** berisi struktur tabel + data demo. Impor lewat phpMyAdmin (database `sptjp` → tab **Import**) jika ingin melihat database tanpa menjalankan migration. File unggahan demo (KTM, KRS, CV) yang dirujuk SQL tersebut sudah ada di `storage/app/private`.

> NPM disimpan **terenkripsi** dengan `APP_KEY` di `.env`. Jangan mengganti `APP_KEY` setelah data dibuat. Jika terlanjur diganti, jalankan ulang `php artisan migrate:fresh --seed`.

### Pengaturan database
Bawaan `.env` memakai akun XAMPP standar:
```
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sptjp
DB_USERNAME=root
DB_PASSWORD=
```
Ubah bila MySQL Anda memakai kata sandi atau port lain.

## 3. Akun demo

Kata sandi semua akun: **`password123`**. Di halaman Masuk juga ada tombol **Masuk cepat** (hanya muncul saat `APP_ENV=local`).

| Email | Peran | Status |
|---|---|---|
| reza.pratama@widyatama.ac.id | Mahasiswa | Terverifikasi |
| nadia.putri@widyatama.ac.id | Mahasiswa | Terverifikasi |
| fajar.hidayat@widyatama.ac.id | Mahasiswa | Pending |
| sinta.maharani@widyatama.ac.id | Mahasiswa | Kedaluwarsa |
| bima.saputra@widyatama.ac.id | Mahasiswa | Ditolak |
| lulu.chandra@bimbelcerdasprima.test | Employer (Bimbel Cerdas Prima) | Terverifikasi |
| ratna@tokokueratna.test | Employer (Perorangan) | Pending |
| admin@sptjp.test | Admin | — |

Nama mahasiswa, NPM, dan KTM demo fiktif (KTM bertanda *DATA DEMO — BUKAN DOKUMEN ASLI*, tanpa nama/logo kampus). Email Employer/Admin memakai domain `.test`, domain khusus pengujian yang tidak bisa menerima email sungguhan.

**Registrasi baru:** email Mahasiswa harus berakhiran domain kampus yang dipilih, termasuk subdomain-nya (pilih UGM → `@ugm.ac.id` dan `@mail.ugm.ac.id` diterima). Email pribadi (Gmail, Yahoo, Outlook, dll.) ditolak. Kampus belum ada di daftar? Admin menambahkannya di menu **Perguruan Tinggi**.

## 4. Daftar perguruan tinggi

Data awal diisi migrasi `2026_10_29_000100_revisi1_perguruan_tinggi` dari `app/Support/Kampus.php`: **10 PTN + 10 PTS teratas Indonesia versi Webometrics edisi Januari 2026** (rekap [Medcom.id – PTN](https://www.medcom.id/pendidikan/news-pendidikan/lKY3wvVb-ptn-terbaik-di-indonesia-versi-webometrics-2026-kampus-impianmu-masuk-daftar), [Medcom.id – PTS](https://www.medcom.id/pendidikan/news-pendidikan/Rkj1lG3b-pts-terbaik-di-indonesia-versi-webometrics-2026-binus-nomor-satu)), ditambah Universitas Widyatama. Webometrics mengukur visibilitas web, bukan mutu akademik.

| Negeri | Domain | Swasta | Domain |
|---|---|---|---|
| Universitas Indonesia | ui.ac.id | Universitas Bina Nusantara | binus.ac.id |
| Universitas Gadjah Mada | ugm.ac.id | Telkom University | telkomuniversity.ac.id |
| Institut Teknologi Bandung | itb.ac.id | Universitas Muhammadiyah Yogyakarta | umy.ac.id |
| IPB University | ipb.ac.id | Universitas Muhammadiyah Malang | umm.ac.id |
| Universitas Brawijaya | ub.ac.id | Universitas Muhammadiyah Surakarta | ums.ac.id |
| Universitas Diponegoro | undip.ac.id | Universitas Medan Area | uma.ac.id |
| Universitas Sebelas Maret | uns.ac.id | Universitas Pelita Harapan | uph.edu |
| Institut Teknologi Sepuluh Nopember | its.ac.id | Universitas Kristen Satya Wacana | uksw.edu |
| Universitas Hasanuddin | unhas.ac.id | Universitas Katolik Parahyangan | unpar.ac.id |
| Universitas Pendidikan Indonesia | upi.edu | Universitas Ahmad Dahlan | uad.ac.id |
| | | Universitas Widyatama | widyatama.ac.id |

> **Asumsi:** domain di atas adalah domain situs resmi kampus. Format email mahasiswa tiap kampus (mis. `student.`, `mail.`, `webmail.`) tidak dicek satu per satu; karena subdomain ikut diterima, format itu umumnya tetap lolos. Bila ada yang salah, ubah lewat menu Admin → **Perguruan Tinggi**. Catatan keamanan: domain induk juga menerima email staf/dosen, jadi kecocokan domain hanya penyaring awal — status mahasiswa aktif tetap dipastikan Admin lewat KTM + KRS/surat aktif.

## 5. Email kode verifikasi

Bawaan `.env`: `MAIL_MAILER=log` → email **tidak** dikirim, isinya ditulis ke `storage/logs/laravel.log`, dan kode tampil di halaman Verifikasi Email (khusus `APP_ENV=local`). Kode sudah siap mengirim email sungguhan (`app/Mail/KodeVerifikasiMail.php` + `resources/views/emails/`); cukup ubah `.env`:

```ini
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=akunanda@gmail.com
MAIL_PASSWORD=abcdefghijklmnop        # App Password Gmail 16 huruf, BUKAN kata sandi Gmail
MAIL_FROM_ADDRESS="akunanda@gmail.com"
MAIL_FROM_NAME="${APP_NAME}"
```

App Password dibuat di Akun Google → Keamanan (wajib Verifikasi 2 Langkah aktif). Setelah mengubah `.env`:
```bat
php artisan config:clear
php artisan sptjp:tes-email alamat@tujuan.com
```
Saat hosting nanti, ganti dengan SMTP dari penyedia hosting (host, port, username, password dari cPanel/penyedia). Bila pengiriman gagal, pengguna melihat peringatan dan bisa menekan **Kirim ulang kode**; detail galat tercatat di `storage/logs/laravel.log`. Setelah SMTP aktif, kode tidak lagi ditampilkan di layar.

## 6. Peta halaman

| ID | Halaman | Route | Controller | View |
|---|---|---|---|---|
| UMM-01 | Beranda | `GET /` | — | `beranda` |
| UMM-02 | Masuk | `GET/POST /masuk` | `Auth\MasukController` | `auth/masuk` |
| MHS-01 | Registrasi Mahasiswa | `GET/POST /daftar/mahasiswa` | `Auth\RegistrasiMahasiswaController` | `auth/registrasi-mahasiswa` |
| MHS-02 | Verifikasi Email | `GET/POST /verifikasi-email` | `Auth\VerifikasiEmailController` | `auth/verifikasi-email` |
| MHS-03 | Verifikasi Status | `GET/POST /mahasiswa/verifikasi` | `Mahasiswa\VerifikasiController` | `mahasiswa/verifikasi` |
| MHS-04 | Cari Lowongan | `GET /mahasiswa/lowongan` | `Mahasiswa\LowonganController@index` | `mahasiswa/lowongan-index` |
| MHS-05 | Detail Lowongan | `GET /mahasiswa/lowongan/{id}` | `Mahasiswa\LowonganController@show` | `mahasiswa/lowongan-show` |
| MHS-06 | Formulir Lamaran | `GET/POST /mahasiswa/lowongan/{id}/lamar` | `Mahasiswa\LamaranController` | `mahasiswa/lamaran-create` |
| MHS-07 | Lamaran Saya | `GET /mahasiswa/lamaran` | `Mahasiswa\LamaranController@index` | `mahasiswa/lamaran-index` |
| MHS-08 | Profil & Availability | `GET/PUT /mahasiswa/profil` | `Mahasiswa\ProfilController` | `mahasiswa/profil` |
| MHS-09 | Status Akses | `GET /mahasiswa/status`, `POST …/reverifikasi` | `Mahasiswa\StatusController` | `mahasiswa/status` |
| EMP-01 | Registrasi Employer | `GET/POST /daftar/employer` | `Auth\RegistrasiEmployerController` | `auth/registrasi-employer` |
| EMP-02 | Verifikasi Employer | `GET/POST /employer/verifikasi` | `Employer\VerifikasiController` | `employer/verifikasi` |
| EMP-03 | Dashboard | `GET /employer/dashboard` | `Employer\DashboardController` | `employer/dashboard` |
| EMP-04 | Formulir Lowongan (UC1) | `GET /employer/lowongan/buat`, `POST /employer/lowongan`, `GET …/{id}/ubah`, `PUT …/{id}` | `Employer\LowonganController` | `employer/lowongan-form` |
| EMP-05 | Lowongan Saya | `GET /employer/lowongan` | `Employer\LowonganController@index` | `employer/lowongan-index` |
| EMP-06 | Kelola Pelamar | `GET /employer/lowongan/{id}/pelamar` | `Employer\PelamarController` | `employer/pelamar` |
| ADM-01 | Dashboard Admin | `GET /admin` | `Admin\DashboardController` | `admin/dashboard` |
| ADM-02 | Antrean Verifikasi | `GET /admin/verifikasi` | `Admin\VerifikasiController@index` | `admin/verifikasi-index` |
| ADM-03 | Tinjau Verifikasi | `GET /admin/verifikasi/{id}`, `POST …/keputusan` | `Admin\VerifikasiController` | `admin/verifikasi-show` |
| ADM-04 | Moderasi Lowongan | `GET /admin/moderasi`, `POST …/setujui`, `POST …/tolak` | `Admin\ModerasiController` | `admin/moderasi` |
| ADM-05 | Monitoring Eligibilitas | `GET /admin/eligibilitas` + `POST` periode/cek/cabut | `Admin\EligibilitasController` | `admin/eligibilitas` |
| ADM-06 | Perguruan Tinggi | `GET/POST /admin/perguruan-tinggi`, `PUT/DELETE …/{id}` | `Admin\PerguruanTinggiController` | `admin/perguruan-tinggi` |

Daftar lengkap route: `php artisan route:list --except-vendor`.

## 7. Database

11 tabel aplikasi (ditambah tabel bawaan Laravel: `sessions`, `cache`, `jobs`, `password_reset_tokens`).

```mermaid
erDiagram
  users ||--o| mahasiswa : "1 : 0..1"
  users ||--o| employer : "1 : 0..1"
  users ||--o| admin : "1 : 0..1"
  perguruan_tinggi ||--o{ mahasiswa : menaungi
  mahasiswa ||--o{ availability : memiliki
  employer ||--o{ lowongan : membuat
  lowongan ||--o{ jadwal_lowongan : memiliki
  mahasiswa ||--o{ lamaran : mengirim
  lowongan ||--o{ lamaran : menerima
  users ||--o{ verifikasi : mengajukan
  admin |o--o{ verifikasi : memeriksa
  admin |o--o{ lowongan : memoderasi
  periode_semester |o--o{ verifikasi : "berlaku pada"
```

| Tabel | Isi |
|---|---|
| `users` | Akun ketiga aktor; `peran`, `status_akun` (pending/terverifikasi/ditolak/kedaluwarsa), kode verifikasi email |
| `perguruan_tinggi` | Nama, singkatan, jenis (negeri/swasta), domain email — boleh lebih dari satu, dipisah koma (validasi registrasi) |
| `periode_semester` | Periode aktif & `batas_berlaku` verifikasi |
| `mahasiswa` | NPM **terenkripsi** + `npm_hash` (cek duplikasi), prodi, jenjang, semester, `berlaku_sampai` |
| `employer` | Tipe, nama usaha, NIB, alamat |
| `admin` | Profil Admin |
| `availability` | Slot kosong Mahasiswa (hari × slot) |
| `lowongan` | Data lowongan + status (draft/menunggu_moderasi/publik/ditolak/ditutup) |
| `jadwal_lowongan` | Slot kerja lowongan (hari × slot) |
| `lamaran` | Lamaran + status (dikirim/ditinjau/diterima/ditolak) |
| `verifikasi` | Riwayat pengajuan verifikasi awal & re-verifikasi beserta file dokumen |

File unggahan (KTM, bukti aktif, dokumen legalitas, CV) disimpan **privat** di `storage/app/private` dan hanya bisa dibuka lewat controller yang memeriksa hak akses: dokumen verifikasi hanya untuk Admin, CV hanya untuk Employer pemilik lowongan.

## 8. Aturan bisnis yang dijalankan di server

| Kode | Aturan | Letak |
|---|---|---|
| K1 | Registrasi Mahasiswa wajib email berdomain (atau subdomain) kampus terpilih, email pribadi ditolak; kode verifikasi 6 digit, 10 menit, maks. 3 percobaan | `RegistrasiMahasiswaController`, `VerifikasiEmailController` |
| BR-02 | Satu NPM per perguruan tinggi (cek via hash, NPM tetap terenkripsi) | `Mahasiswa\VerifikasiController` |
| BR-03/04 | Mahasiswa Pending hanya bisa mencari; melamar hanya untuk akun Terverifikasi, sekali per lowongan | `LamaranController`, unique index `lamaran` |
| BR-05/08, K13 | Verifikasi lewat `berlaku_sampai` → Kedaluwarsa; akses dibatasi ke Lamaran Saya, Profil, Status Akses | `AksesMahasiswa` middleware, `sptjp:cek-kedaluwarsa` |
| BR-09 (AF1) | Lowongan tidak bisa dipublikasikan bila field wajib kosong; ringkasan field ditampilkan | `Employer\LowonganController@simpan` |
| BR-10 (AF2) | Employer belum Terverifikasi: publikasi ditolak, lowongan disimpan sebagai Draft | sda. |
| BR-12, K11 | Lowongan yang lolos pemeriksaan masuk antrean moderasi; hanya status Publik yang tampil | `ModerasiController`, scope `Lowongan::tampil()` |
| BR-15/16/17 | Beban kerja ≤ total jam slot; durasi ≤ 6 bulan; batas lamaran besok s.d. 60 hari | `Employer\LowonganController` |
| BR-18 | Lowongan "cocok" bila seluruh slot kerja ada di availability | `App\Support\Jadwal::kecocokan()` |
| BR-19/20 | Employer hanya melihat pelamar lowongan miliknya; telepon tampil setelah Diterima | `PelamarController` |
| BR-21 | Verifikasi Employer ditolak → lowongan Publik miliknya ditutup | `Admin\VerifikasiController` |
| BR-23 | Bukti pembayaran UKT ditolak sebagai bukti aktif | `Mahasiswa\VerifikasiController`, `StatusController` |

## 9. Pemeriksaan harian

Perintah berikut mengubah Mahasiswa yang melewati masa berlaku menjadi Kedaluwarsa dan menutup lowongan yang lewat batas lamaran:
```bat
php artisan sptjp:cek-kedaluwarsa
php artisan sptjp:cek-kedaluwarsa --tanggal=2027-03-01   (simulasi tanggal tertentu)
```
Agar berjalan otomatis setiap hari pukul 00.05, biarkan `php artisan schedule:work` berjalan di terminal terpisah. Tanpa scheduler pun, status Mahasiswa tetap diperiksa setiap kali ia membuka aplikasi. Admin juga bisa menjalankannya dari halaman **Monitoring Eligibilitas**.

## 10. Mengatasi masalah

| Gejala | Penyelesaian |
|---|---|
| `could not find driver` | Aktifkan `extension=pdo_mysql` di `php.ini` |
| `SQLSTATE[HY000] [1049] Unknown database 'sptjp'` | Buat database `sptjp` di phpMyAdmin |
| `SQLSTATE[HY000] [2002]` / koneksi ditolak | Jalankan MySQL di XAMPP Control Panel; cek `DB_PORT` |
| `Access denied for user 'root'` | Isi `DB_PASSWORD` di `.env` sesuai MySQL Anda |
| `The MAC is invalid` di halaman Admin | `APP_KEY` berubah; jalankan `php artisan migrate:fresh --seed` |
| `Too Many Attempts` saat masuk | Batas 10 percobaan per menit; tunggu 1 menit |
| Halaman 419 *Sesi berakhir* | Muat ulang halaman, lalu kirim ulang formulir |
| Upload file gagal tanpa pesan | Aktifkan `extension=fileinfo`; pastikan `upload_max_filesize` ≥ 2M |
| `rename(...): Access is denied` di `storage/framework/views` | Antivirus/OneDrive mengunci file cache tampilan. Jalankan `php artisan view:clear` lalu `php artisan view:cache`; jangan simpan proyek di folder OneDrive |
| `Duplicate entry ... users_email_unique` | Formulir terkirim dua kali; sudah dicegah sejak Revisi 1. Akun tetap dibuat sekali — tinggal Masuk |
| Email kode tidak sampai | Cek folder spam; jalankan `php artisan sptjp:tes-email alamat@anda.com` untuk melihat pesan galat SMTP |
| `php` tidak dikenali | Pakai `C:\xampp\php\php.exe artisan …` atau tambahkan `C:\xampp\php` ke PATH |

## 11. Struktur proyek

```
app/
  Console/Commands/CekKedaluwarsa.php   pemeriksaan harian
  Console/Commands/TesEmail.php         uji pengaturan SMTP
  Mail/KodeVerifikasiMail.php           email kode verifikasi
  Http/Controllers/{Auth,Mahasiswa,Employer,Admin}/
  Http/Middleware/                      peran, email terverifikasi, akses per status
  Models/                               11 model Eloquent
  Services/                             kode verifikasi, pemeliharaan
  Support/                              Jadwal (grid & kecocokan), Fmt (Rupiah/tanggal), Status (label), Kampus (daftar PT)
database/migrations/                    skema tabel
database/seeders/DatabaseSeeder.php     data demo (fiktif)
database/sptjp.sql                      ekspor database siap impor
lang/id/validation.php                  pesan validasi Bahasa Indonesia
public/css, public/js, public/fonts     aset (ikon & huruf disimpan lokal, tanpa internet)
resources/views/                        23 halaman Blade + email + layout + komponen
routes/web.php                          seluruh route
```

## 12. Lisensi pihak ketiga

Laravel (MIT), ikon Lucide (ISC), huruf Plus Jakarta Sans (SIL Open Font License 1.1, lihat `public/fonts/`).
