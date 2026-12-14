<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Models\PeriodeSemester;
use App\Models\Verifikasi;
use App\Support\Status;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/** ADM-02 Antrean Verifikasi & ADM-03 Tinjau Verifikasi (K10, K12, K13). */
class VerifikasiController extends Controller
{
    public function index(Request $request)
    {
        $peran = $request->input('peran') === 'employer' ? 'employer' : 'mahasiswa';
        $status = $request->has('status') ? (string) $request->input('status') : 'pending';
        $jenis = (string) $request->input('jenis', '');
        $cari = trim((string) $request->input('q', ''));
        $q = Verifikasi::with(['user.mahasiswa.perguruanTinggi', 'user.employer'])->whereHas('user', fn ($u) => $u->where('peran', $peran)
            ->when($cari !== '', fn ($w) => $w->where(fn ($x) => $x->where('name', 'like', "%$cari%")->orWhere('email', 'like', "%$cari%"))));
        if (in_array($status, ['pending', 'disetujui', 'ditolak'])) $q->where('status', $status);
        if (in_array($jenis, ['awal', 're_verifikasi'])) $q->where('jenis', $jenis);
        $daftar = $q->oldest('diajukan_pada')->get();
        $jumlah = Verifikasi::where('status', 'pending')->join('users', 'users.id', '=', 'verifikasi.user_id')
            ->selectRaw('users.peran, count(*) n')->groupBy('users.peran')->pluck('n', 'peran');
        return view('admin.verifikasi-index', compact('daftar', 'peran', 'status', 'jenis', 'cari', 'jumlah'));
    }

    public function show(Verifikasi $verifikasi)
    {
        $verifikasi->load(['user.mahasiswa.perguruanTinggi', 'user.employer', 'periode', 'pemeriksa.user']);
        $user = $verifikasi->user;
        $duplikat = false;
        if ($user->isMahasiswa() && $user->mahasiswa->npm_hash) {
            $duplikat = Mahasiswa::where('perguruan_tinggi_id', $user->mahasiswa->perguruan_tinggi_id)
                ->where('npm_hash', $user->mahasiswa->npm_hash)->where('id', '!=', $user->mahasiswa->id)->exists();
        }
        $dokumen = array_filter(['ktm' => $verifikasi->ktm_file, 'bukti' => $verifikasi->bukti_aktif_file, 'legalitas' => $verifikasi->dokumen_legalitas_file]);
        return view('admin.verifikasi-show', ['v' => $verifikasi, 'user' => $user, 'duplikat' => $duplikat, 'dokumen' => $dokumen,
            'periode' => PeriodeSemester::aktif(),
            'alasan' => $user->isMahasiswa() ? Status::ALASAN_TOLAK_MAHASISWA : Status::ALASAN_TOLAK_EMPLOYER]);
    }

    /** Menampilkan dokumen secara inline untuk Admin saja (tanpa tombol unduh, tidak di-cache). */
    public function dokumen(Verifikasi $verifikasi, string $jenis)
    {
        $path = ['ktm' => $verifikasi->ktm_file, 'bukti' => $verifikasi->bukti_aktif_file, 'legalitas' => $verifikasi->dokumen_legalitas_file][$jenis] ?? null;
        abort_unless($path && Storage::disk('local')->exists($path), 404, 'Dokumen gagal dimuat.');
        return Storage::disk('local')->response($path, null, ['Cache-Control' => 'no-store, private', 'X-Content-Type-Options' => 'nosniff'], 'inline');
    }

    public function putuskan(Request $request, Verifikasi $verifikasi)
    {
        abort_unless($verifikasi->status === 'pending', 403, 'Pengajuan ini sudah diputuskan.');
        $user = $verifikasi->user;
        $jumlahCek = $user->isMahasiswa() ? 4 : 3;
        $alasan = $user->isMahasiswa() ? Status::ALASAN_TOLAK_MAHASISWA : Status::ALASAN_TOLAK_EMPLOYER;
        $data = $request->validate([
            'keputusan' => ['required', Rule::in(['setujui', 'tolak'])],
            'cek' => ['exclude_unless:keputusan,setujui', 'required', 'array', 'size:' . $jumlahCek],
            'alasan' => ['exclude_unless:keputusan,tolak', 'required', Rule::in($alasan)],
            'catatan' => ['nullable', 'string', 'max:300', Rule::requiredIf(fn () => $request->input('keputusan') === 'tolak' && $request->input('alasan') === 'Lainnya')],
        ], [
            'cek.required' => 'Centang seluruh daftar periksa sebelum menyetujui.', 'cek.size' => 'Centang seluruh daftar periksa sebelum menyetujui.',
            'alasan.required' => 'Pilih alasan penolakan.', 'catatan.required' => 'Catatan wajib diisi bila alasan Lainnya.',
        ]);
        $periode = PeriodeSemester::aktif();
        if ($data['keputusan'] === 'setujui' && $user->isMahasiswa() && ! $periode) {
            return back()->with('galat', 'Belum ada periode semester aktif. Atur periode di Monitoring Eligibilitas terlebih dahulu.');
        }
        $admin = $request->user()->admin;
        DB::transaction(function () use ($verifikasi, $user, $data, $periode, $admin) {
            $setuju = $data['keputusan'] === 'setujui';
            $verifikasi->update(['status' => $setuju ? 'disetujui' : 'ditolak', 'alasan_penolakan' => $setuju ? null : $data['alasan'],
                'catatan' => $data['catatan'] ?? null, 'diperiksa_oleh' => $admin->id, 'diputuskan_pada' => now()]);
            $user->forceFill(['status_akun' => $setuju ? 'terverifikasi' : 'ditolak'])->save();
            if ($user->isMahasiswa() && $setuju) $user->mahasiswa->update(['berlaku_sampai' => $periode->batas_berlaku]);
            if ($user->isEmployer()) {
                if ($setuju) $user->employer->update(['terverifikasi_pada' => now()]);
                else $user->employer->lowongan()->where('status', 'publik')->update(['status' => 'ditutup']); // BR-21
            }
        });
        $pesan = $data['keputusan'] === 'setujui' ? 'Verifikasi disetujui.' : 'Verifikasi ditolak. Alasan ditampilkan kepada pengguna.';
        return redirect()->route('admin.verifikasi.index', ['peran' => $user->peran])->with('sukses', $pesan);
    }
}
