<?php

namespace App\Http\Controllers\Api\Employer;

use App\Http\Controllers\Controller;
use App\Http\Resources\LamaranResource;
use App\Models\Lamaran;
use App\Models\Lowongan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Kelola pelamar via API (padanan EMP-06). BR-19: hanya pelamar lowongan milik sendiri. */
class PelamarController extends Controller
{
    /** GET /api/employer/lowongan/{id}/pelamar */
    public function index(Request $request, Lowongan $lowongan)
    {
        $this->cekAkses($request);
        $this->milikSaya($request, $lowongan);
        $lamaran = $lowongan->lamaran()->with(['mahasiswa.user', 'mahasiswa.perguruanTinggi'])->latest('dikirim_pada')->get();
        return LamaranResource::collection($lamaran);
    }

    /** GET /api/employer/lamaran/{id} — membuka detail menandai lamaran "ditinjau" (sama seperti web). */
    public function show(Request $request, Lamaran $lamaran)
    {
        $this->cekAkses($request);
        $this->milikSaya($request, $lamaran->lowongan);
        if ($lamaran->status === 'dikirim') $lamaran->update(['status' => 'ditinjau']);
        return new LamaranResource($lamaran->load(['mahasiswa.user', 'mahasiswa.perguruanTinggi']));
    }

    /** PATCH /api/employer/lamaran/{id} — body {"status": "diterima"|"ditolak", "catatan_employer": "..."} */
    public function patch(Request $request, Lamaran $lamaran)
    {
        $this->cekAkses($request);
        $this->milikSaya($request, $lamaran->lowongan);
        $data = $request->validate([
            'status' => ['required', Rule::in(['diterima', 'ditolak'])],
            'catatan_employer' => 'nullable|string|max:300',
        ]);
        $lamaran->update([
            'status' => $data['status'],
            'catatan_employer' => $data['status'] === 'ditolak' ? ($data['catatan_employer'] ?? null) : $lamaran->catatan_employer,
        ]);
        return (new LamaranResource($lamaran->load(['mahasiswa.user', 'mahasiswa.perguruanTinggi'])))
            ->additional(['message' => 'Status lamaran diperbarui menjadi ' . ucfirst($data['status']) . '.']);
    }

    /** Padanan AksesEmployer: wajib sudah kirim verifikasi; akun ditolak tidak boleh mengelola pelamar. */
    private function cekAkses(Request $request): void
    {
        $user = $request->user();
        abort_unless($user->verifikasi()->exists(), 403, 'Kirim dokumen verifikasi akun lewat website terlebih dahulu.');
        abort_if($user->status_akun === 'ditolak', 403, 'Verifikasi akun ditolak. Ajukan ulang lewat website.');
    }

    private function milikSaya(Request $request, Lowongan $lowongan): void
    {
        abort_unless($lowongan->employer_id === $request->user()->employer->id, 403, 'Anda tidak memiliki akses ke data pelamar lowongan ini.');
    }
}
