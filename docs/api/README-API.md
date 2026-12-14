# Dokumentasi REST API — Student Part-Time Job Platform

Base URL lokal: `http://127.0.0.1:8000/api`
Format: JSON. Setiap request kirim header `Accept: application/json`.
Autentikasi: Laravel Sanctum (Bearer token). Login dulu, lalu kirim header `Authorization: Bearer <token>`.

## Menjalankan
```
php artisan migrate                 # sekali saja, membuat tabel personal_access_tokens
php artisan route:list --path=api   # cek daftar endpoint
php artisan serve                   # atau jalankan.bat
```
Import `docs/api/SPTJP-API.postman_collection.json` ke Postman.
Akun demo (kata sandi `password123`): `admin@sptjp.test` (admin), `lulu.chandra@bimbelcerdasprima.test` (employer), `reza.pratama@widyatama.ac.id` (mahasiswa).

## Daftar endpoint

### Auth
| Method | Endpoint | Akses | Keterangan |
|---|---|---|---|
| POST | `/login` | Publik | Body: `email`, `password`. Respons berisi `token`. Dibatasi 10x/menit |
| GET | `/me` | Token | Profil akun yang sedang login |
| POST | `/logout` | Token | Mencabut token yang dipakai |

### Perguruan Tinggi (data master)
| Method | Endpoint | Akses | Keterangan |
|---|---|---|---|
| GET | `/perguruan-tinggi?jenis=&q=` | Publik | List, filter `jenis` (negeri/swasta) & `q` |
| GET | `/perguruan-tinggi/{id}` | Publik | Detail |
| POST | `/perguruan-tinggi` | Admin | Tambah. Wajib: `nama`, `jenis`, `domain_email`. Opsional: `singkatan` → 201 |
| PUT | `/perguruan-tinggi/{id}` | Admin | Ganti **seluruh** data (semua field wajib; `singkatan` yang tidak dikirim dikosongkan) |
| PATCH | `/perguruan-tinggi/{id}` | Admin | Ubah **sebagian** (hanya field yang dikirim) |
| DELETE | `/perguruan-tinggi/{id}` | Admin | Hapus. 409 bila sudah dipakai akun mahasiswa |

### Lowongan (Employer)
| Method | Endpoint | Keterangan |
|---|---|---|
| GET | `/employer/lowongan?status=` | Lowongan milik sendiri; filter status |
| POST | `/employer/lowongan` | Buat. `aksi`: `draft` (default) / `publikasi`. Publikasi → `menunggu_moderasi`; bila akun belum terverifikasi tetap tersimpan `draft` → 201 |
| GET | `/employer/lowongan/{id}` | Detail |
| PUT | `/employer/lowongan/{id}` | Ganti seluruh isi. Lowongan `ditutup` tidak bisa diubah (409) |
| PATCH | `/employer/lowongan/{id}` | Body `{"status":"ditutup"}` — hanya untuk lowongan `publik` |
| DELETE | `/employer/lowongan/{id}` | Hanya status `draft` (selain itu 409) |
| GET | `/employer/lowongan/{id}/pelamar` | Daftar pelamar |
| GET | `/employer/lamaran/{id}` | Detail lamaran (status `dikirim` → `ditinjau`) |
| PATCH | `/employer/lamaran/{id}` | Body `{"status":"diterima"\|"ditolak","catatan_employer":"..."}` |

Field lowongan: `posisi`, `job_desk` (min 50 karakter), `jenis_kerja` (part_time/freelance_proyek), `sistem_kerja` (onsite/hybrid/remote), `kota`, `alamat_kerja` (wajib kecuali remote), `jadwal_fleksibel` (boolean), `jadwal` (array `"hari-slot"`, mis. `"senin-sore"`), `durasi_nilai`, `durasi_satuan` (hari/minggu/bulan, maks 6 bulan), `beban_kerja_jam_minggu` (1–40, ≤ total jam jadwal), `gaji_min`, `gaji_maks`, `satuan_gaji` (jam/hari/bulan/proyek), `kriteria` (min 20), `jenjang_diterima` (array D3/D4/S1), `batas_lamaran` (besok s.d. 60 hari).

### Lowongan (Mahasiswa)
| Method | Endpoint | Keterangan |
|---|---|---|
| GET | `/lowongan?q=&kota=&jenis=&sistem=&page=` | Lowongan publik yang masih buka, 10 per halaman, ada `kecocokan_jadwal` |
| GET | `/lowongan/{id}` | Detail |

Akun mahasiswa berstatus `kedaluwarsa`/`ditolak` atau belum mengirim verifikasi → 403.

## Kode status
| Kode | Arti |
|---|---|
| 200 | OK |
| 201 | Data baru dibuat |
| 401 | Belum login / token salah |
| 403 | Peran atau status akun tidak berhak |
| 404 | Data / endpoint tidak ditemukan |
| 409 | Konflik aturan bisnis (mis. hapus data yang masih dipakai) |
| 422 | Validasi gagal — lihat objek `errors` per field |
| 429 | Terlalu banyak percobaan login |

## Catatan keamanan & data pribadi
- NPM tidak pernah dikirim lewat API (tersimpan terenkripsi). Telepon mahasiswa hanya tampil ke employer setelah lamaran `diterima`.
- Verifikasi NPM/KTM, registrasi, dan lamaran mahasiswa (upload CV) **belum** tersedia lewat API — masih lewat website.
- Token Sanctum tidak kedaluwarsa (`expiration = null` di `config/sanctum.php`); untuk produksi sebaiknya diberi batas waktu.
