<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\PeriodeSemester;
use App\Models\Verifikasi;
use App\Support\Status;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** MHS-09 Status Akses & Re-verifikasi per semester (K12, K13, K10). */
class StatusController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();
        $m = $user->mahasiswa;
        $periode = PeriodeSemester::aktif();
        $riwayat = $user->verifikasi()->with('periode')->get();
        $rePending = $riwayat->first(fn ($v) => $v->jenis === 're_verifikasi' && $v->status === 'pending');
        $sisaHari = $m->berlaku_sampai ? (int) today()->diffInDays($m->berlaku_sampai, false) : null;
        $hariPengingat = $periode?->hari_pengingat ?? 14;
        $bolehReverif = ! $rePending && ($user->status_akun === 'kedaluwarsa' || ($user->status_akun === 'terverifikasi' && $sisaHari !== null && $sisaHari <= $hariPengingat));
        $ditolak = $riwayat->firstWhere('status', 'ditolak');
        return view('mahasiswa.status', compact('user', 'm', 'periode', 'riwayat', 'rePending', 'sisaHari', 'hariPengingat', 'bolehReverif', 'ditolak'));
    }

    public function reverifikasi(Request $request)
    {
        $user = $request->user();
        $m = $user->mahasiswa;
        $data = $request->validate([
            'semester' => 'required|integer|between:' . max(1, (int) $m->semester) . ',14',
            'jenis_bukti_aktif' => ['required', Rule::in(array_keys(Status::BUKTI_AKTIF))],
            'bukti_aktif' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048', function ($a, $f, $fail) {
                if (preg_match('/ukt|bayar|pembayaran/i', $f->getClientOriginalName())) $fail('Bukti pembayaran UKT tidak diterima. Gunakan KRS atau surat keterangan aktif kuliah.');
            }],
            'keaslian' => 'accepted',
        ], [
            'semester.between' => 'Semester tidak boleh lebih kecil dari semester tercatat (' . $m->semester . ').',
            'bukti_aktif.required' => 'File bukti aktif wajib diunggah.', 'bukti_aktif.mimes' => 'Format file harus JPG, PNG, atau PDF.',
            'keaslian.accepted' => 'Pernyataan keaslian data wajib dicentang.', 'jenis_bukti_aktif.required' => 'Pilih jenis bukti aktif.',
        ]);
        if ($user->verifikasi()->where('jenis', 're_verifikasi')->where('status', 'pending')->exists()) {
            return back()->with('info', 'Bukti aktif sudah terkirim dan sedang menunggu tinjauan Admin.');
        }
        $m->update(['semester' => $data['semester']]);
        Verifikasi::create([
            'user_id' => $user->id, 'jenis' => 're_verifikasi', 'periode_semester_id' => PeriodeSemester::aktif()?->id,
            'jenis_bukti_aktif' => $data['jenis_bukti_aktif'], 'bukti_aktif_file' => $request->file('bukti_aktif')->store('verifikasi/bukti', 'local'),
            'status' => 'pending', 'diajukan_pada' => now(),
        ]);
        return back()->with('sukses', 'Bukti aktif terkirim dan menunggu tinjauan Admin. Akses dipulihkan setelah disetujui.');
    }
}
