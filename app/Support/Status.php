<?php

namespace App\Support;

/** Label & varian badge status — konsisten dengan Bagian 8 dan 15.2 dokumen spesifikasi. */
class Status
{
    public const BADGE = [
        'pending' => ['warning', 'clock', 'Pending'],
        'terverifikasi' => ['success', 'badge-check', 'Terverifikasi'],
        'ditolak' => ['error', 'circle-x', 'Ditolak'],
        'kedaluwarsa' => ['neutral', 'calendar-x', 'Kedaluwarsa'],
        'draft' => ['neutral', 'file-pen', 'Draft'],
        'menunggu_moderasi' => ['warning', 'clock', 'Menunggu moderasi'],
        'publik' => ['success', 'badge-check', 'Publik'],
        'ditutup' => ['neutral', 'lock', 'Ditutup'],
        'dikirim' => ['info', 'send', 'Dikirim'],
        'ditinjau' => ['info', 'eye', 'Ditinjau'],
        'diterima' => ['success', 'circle-check', 'Diterima'],
        'disetujui' => ['success', 'circle-check', 'Disetujui'],
    ];

    public const JENIS_KERJA = ['part_time' => 'Part-time', 'freelance_proyek' => 'Freelance-proyek'];
    public const SISTEM_KERJA = ['onsite' => 'On-site', 'hybrid' => 'Hybrid', 'remote' => 'Remote'];
    public const SATUAN_GAJI = ['jam' => 'per jam', 'hari' => 'per hari', 'bulan' => 'per bulan', 'proyek' => 'per proyek'];
    public const TIPE_EMPLOYER = ['umkm' => 'UMKM', 'startup' => 'Startup', 'perusahaan' => 'Perusahaan', 'perorangan' => 'Perorangan'];
    public const BUKTI_AKTIF = ['krs' => 'KRS semester berjalan', 'surat_aktif' => 'Surat keterangan aktif kuliah'];
    public const KOTA = ['Bandung', 'Cimahi', 'Jakarta', 'Bekasi', 'Bogor', 'Depok', 'Tangerang', 'Surabaya', 'Yogyakarta', 'Semarang'];

    public const ALASAN_TOLAK_MAHASISWA = ['Dokumen tidak terbaca', 'Data tidak sesuai dokumen', 'Bukti aktif bukan semester berjalan', 'Status tidak aktif atau lulus', 'Lainnya'];
    public const ALASAN_TOLAK_EMPLOYER = ['Dokumen tidak terbaca', 'Data tidak sesuai dokumen', 'Dokumen legalitas tidak valid', 'Lainnya'];
    public const ALASAN_MODERASI = ['Informasi tidak lengkap/tidak konsisten', 'Indikasi penipuan atau meminta biaya', 'Di luar lingkup platform', 'Konten tidak pantas', 'Lainnya'];
}
