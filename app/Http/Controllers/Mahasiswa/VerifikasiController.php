<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Models\PeriodeSemester;
use App\Models\Verifikasi;
use App\Support\Status;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/** MHS-03 Verifikasi Status Mahasiswa: NPM, KTM, bukti aktif semester berjalan (K1, K10, K12). */
class VerifikasiController extends Controller
{
    public function create(Request $request)
    {
        $user = $request->user();
        if ($user->verifikasi()->where('status', 'pending')->exists() || $user->status_akun === 'terverifikasi') {
            return redirect()->route('mahasiswa.status.show');
        }
        return view('mahasiswa.verifikasi', ['m' => $user->mahasiswa, 'tahun' => (int) date('Y')]);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        $m = $user->mahasiswa;
        $tahun = (int) date('Y');
        $data = $request->validate([
            'npm' => ['required', 'regex:/^\d{8,15}$/', function ($a, $v, $fail) use ($m) {
                $dup = Mahasiswa::where('perguruan_tinggi_id', $m->perguruan_tinggi_id)->where('npm_hash', Mahasiswa::hashNpm($v))->where('id', '!=', $m->id)->exists();
                if ($dup) $fail('NPM ini sudah terdaftar pada akun lain di perguruan tinggi yang sama. Hubungi Admin bila ini kesalahan.');
            }],
            'program_studi' => 'required|string|min:3|max:100',
            'jenjang' => ['required', Rule::in(['D3', 'D4', 'S1'])],
            'semester' => 'required|integer|between:1,14',
            'tahun_angkatan' => 'required|integer|between:' . ($tahun - 7) . ',' . $tahun,
            'ktm' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'jenis_bukti_aktif' => ['required', Rule::in(array_keys(Status::BUKTI_AKTIF))],
            'bukti_aktif' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048', function ($a, $f, $fail) {
                if (preg_match('/ukt|bayar|pembayaran/i', $f->getClientOriginalName())) $fail('Bukti pembayaran UKT tidak diterima. Gunakan KRS atau surat keterangan aktif kuliah.');
            }],
            'keaslian' => 'accepted',
        ], [
            'npm.regex' => 'NPM hanya boleh berisi angka (8–15 digit).',
            'jenjang.required' => 'Pilih jenjang.', 'jenis_bukti_aktif.required' => 'Pilih jenis bukti aktif.',
            'ktm.required' => 'File KTM wajib diunggah.', 'bukti_aktif.required' => 'File bukti aktif wajib diunggah.',
            'ktm.mimes' => 'Format file harus JPG, PNG, atau PDF.', 'bukti_aktif.mimes' => 'Format file harus JPG, PNG, atau PDF.',
            'keaslian.accepted' => 'Pernyataan keaslian data wajib dicentang.',
        ]);

        DB::transaction(function () use ($request, $user, $m, $data) {
            $m->setNpm($data['npm']);
            $m->fill(['program_studi' => $data['program_studi'], 'jenjang' => $data['jenjang'], 'semester' => $data['semester'], 'tahun_angkatan' => $data['tahun_angkatan']])->save();
            Verifikasi::create([
                'user_id' => $user->id, 'jenis' => 'awal', 'periode_semester_id' => PeriodeSemester::aktif()?->id,
                'ktm_file' => $request->file('ktm')->store('verifikasi/ktm', 'local'),
                'jenis_bukti_aktif' => $data['jenis_bukti_aktif'],
                'bukti_aktif_file' => $request->file('bukti_aktif')->store('verifikasi/bukti', 'local'),
                'status' => 'pending', 'diajukan_pada' => now(),
            ]);
            $user->forceFill(['status_akun' => 'pending'])->save();
        });
        return redirect()->route('mahasiswa.lowongan.index')->with('sukses', 'Data verifikasi terkirim. Admin akan meninjau data Anda; status dapat dipantau di halaman Status Akses.');
    }
}
