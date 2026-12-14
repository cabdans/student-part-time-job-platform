<?php

namespace App\Http\Controllers\Api\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Http\Resources\LowonganResource;
use App\Models\Lowongan;
use App\Services\Pemeliharaan;
use App\Support\Jadwal;
use Illuminate\Http\Request;

/** Cari & lihat lowongan via API untuk Mahasiswa (padanan MHS-04 & MHS-05). */
class LowonganController extends Controller
{
    /** GET /api/lowongan?q=&kota=&jenis=&sistem=&page= */
    public function index(Request $request)
    {
        $m = $this->cekAkses($request);
        $avail = $m->load('availability')->slotKunci();

        $q = trim((string) $request->input('q', ''));
        $lowongan = Lowongan::tampil()->with(['employer.user', 'jadwal'])
            ->when($q !== '', fn ($w) => $w->where(fn ($x) => $x->where('posisi', 'like', "%{$q}%")
                ->orWhere('job_desk', 'like', "%{$q}%")
                ->orWhereHas('employer', fn ($e) => $e->where('nama_usaha', 'like', "%{$q}%"))))
            ->when($request->filled('kota'), fn ($w) => $w->where('kota', $request->input('kota')))
            ->when($request->filled('jenis'), fn ($w) => $w->where('jenis_kerja', $request->input('jenis')))
            ->when($request->filled('sistem'), fn ($w) => $w->where('sistem_kerja', $request->input('sistem')))
            ->latest('dipublikasikan_pada')
            ->paginate(10)->withQueryString();

        $lowongan->getCollection()->each(fn ($l) => $l->cocok = Jadwal::kecocokan($l->slotKunci(), $l->jadwal_fleksibel, $avail));

        return LowonganResource::collection($lowongan);
    }

    /** GET /api/lowongan/{id} */
    public function show(Request $request, Lowongan $lowongan)
    {
        $m = $this->cekAkses($request);
        abort_unless(in_array($lowongan->status, ['publik', 'ditutup'], true), 404, 'Lowongan tidak ditemukan atau sudah tidak tersedia.');

        $lowongan->load(['employer.user', 'jadwal']);
        $lowongan->cocok = Jadwal::kecocokan($lowongan->slotKunci(), $lowongan->jadwal_fleksibel, $m->load('availability')->slotKunci());

        return new LowonganResource($lowongan);
    }

    /** Padanan middleware AksesMahasiswa: wajib sudah kirim verifikasi dan status tidak kedaluwarsa/ditolak (BR-05, BR-08). */
    private function cekAkses(Request $request)
    {
        $user = $request->user();
        Pemeliharaan::cekMahasiswa($user);
        abort_unless($user->verifikasi()->exists(), 403, 'Kirim data verifikasi status mahasiswa lewat website terlebih dahulu.');
        abort_if(in_array($user->status_akun, ['kedaluwarsa', 'ditolak'], true), 403,
            $user->status_akun === 'kedaluwarsa'
                ? 'Masa verifikasi status mahasiswa telah berakhir. Lakukan verifikasi ulang lewat website.'
                : 'Verifikasi akun ditolak. Perbaiki data lalu ajukan ulang lewat website.');
        return $user->mahasiswa;
    }
}
