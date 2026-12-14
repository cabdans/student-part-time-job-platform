<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Models\PeriodeSemester;
use App\Models\Verifikasi;
use App\Services\Pemeliharaan;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/** ADM-05 Monitoring Eligibilitas (K12, K13) — tanpa integrasi PDDikti/kampus. */
class EligibilitasController extends Controller
{
    public function index(Request $request)
    {
        $periode = PeriodeSemester::aktif();
        $filter = in_array($request->input('filter'), ['segera', 'kedaluwarsa', 'pending', 'ditolak']) ? $request->input('filter') : 'semua';
        $hp = $periode?->hari_pengingat ?? 14;
        $semua = Mahasiswa::with(['user', 'perguruanTinggi'])->get()->sortBy('user.name')->values();
        $rePending = Verifikasi::where('jenis', 're_verifikasi')->where('status', 'pending')->pluck('id', 'user_id');
        $sisa = fn ($m) => $m->user->status_akun === 'terverifikasi' && $m->berlaku_sampai ? (int) today()->diffInDays($m->berlaku_sampai, false) : null;
        $statistik = [
            ['Terverifikasi', $semua->where('user.status_akun', 'terverifikasi')->count(), 'badge-check', ''],
            ["Berakhir ≤ {$hp} hari", $semua->filter(fn ($m) => ($s = $sisa($m)) !== null && $s <= $hp)->count(), 'calendar-clock', 'stat--warn'],
            ['Kedaluwarsa', $semua->where('user.status_akun', 'kedaluwarsa')->count(), 'calendar-x', ''],
        ];
        $daftar = $semua->filter(fn ($m) => match ($filter) {
            'segera' => ($s = $sisa($m)) !== null && $s <= $hp,
            'semua' => true,
            default => $m->user->status_akun === $filter,
        })->values();
        return view('admin.eligibilitas', compact('periode', 'filter', 'daftar', 'statistik', 'rePending', 'sisa', 'hp'));
    }

    public function simpanPeriode(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|min:5|max:50',
            'tanggal_mulai' => 'required|date',
            'batas_berlaku' => 'required|date|after:tanggal_mulai',
            'hari_pengingat' => 'required|integer|between:1,30',
        ], ['batas_berlaku.after' => 'Batas berlaku harus setelah tanggal mulai.']);
        DB::transaction(function () use ($data) {
            $p = PeriodeSemester::aktif();
            if ($p && $p->nama === $data['nama']) { $p->update($data); return; }
            PeriodeSemester::query()->update(['aktif' => false]);
            PeriodeSemester::create($data + ['aktif' => true]);
        });
        return back()->with('sukses', 'Periode semester disimpan. Verifikasi yang disetujui setelah ini berlaku sampai ' . Carbon::parse($data['batas_berlaku'])->locale('id')->translatedFormat('j F Y') . '.');
    }

    public function cek(Request $request)
    {
        $data = $request->validate(['tanggal' => 'nullable|date|after_or_equal:today'], ['tanggal.after_or_equal' => 'Tanggal pemeriksaan tidak boleh sebelum hari ini.']);
        $tgl = isset($data['tanggal']) ? Carbon::parse($data['tanggal']) : today();
        $hasil = Pemeliharaan::jalankan($tgl);
        return back()->with('info', "Pemeriksaan per tanggal {$tgl->locale('id')->translatedFormat('j F Y')} selesai: {$hasil['mahasiswa']} akun berubah menjadi Kedaluwarsa, {$hasil['lowongan']} lowongan ditutup karena lewat batas lamaran.");
    }

    public function cabut(Request $request, Mahasiswa $mahasiswa)
    {
        $data = $request->validate(['alasan' => ['required', Rule::in(['Status tidak aktif atau lulus', 'Lainnya'])], 'catatan' => 'nullable|string|max:300|required_if:alasan,Lainnya'],
            ['alasan.required' => 'Pilih alasan.', 'catatan.required_if' => 'Catatan wajib diisi bila alasan Lainnya.']);
        DB::transaction(function () use ($request, $mahasiswa, $data) {
            Verifikasi::create(['user_id' => $mahasiswa->user_id, 'jenis' => 're_verifikasi', 'periode_semester_id' => PeriodeSemester::aktif()?->id,
                'status' => 'ditolak', 'alasan_penolakan' => $data['alasan'], 'catatan' => trim('Verifikasi dicabut oleh Admin. ' . ($data['catatan'] ?? '')),
                'diperiksa_oleh' => $request->user()->admin->id, 'diajukan_pada' => now(), 'diputuskan_pada' => now()]);
            $mahasiswa->user->forceFill(['status_akun' => 'ditolak'])->save();
        });
        return back()->with('sukses', "Verifikasi {$mahasiswa->user->name} dicabut. Status akun menjadi Ditolak.");
    }
}
