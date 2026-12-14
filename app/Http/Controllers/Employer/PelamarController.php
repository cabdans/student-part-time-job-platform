<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Models\Lamaran;
use App\Models\Lowongan;
use App\Support\Jadwal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/** EMP-06 Kelola Pelamar (K9). BR-19: hanya pelamar lowongan milik sendiri. BR-20: telepon tampil setelah Diterima. */
class PelamarController extends Controller
{
    public function pintasan(Request $request)
    {
        $l = $request->user()->employer->lowongan()->whereIn('status', ['publik', 'ditutup'])->withCount('lamaran')->orderByDesc('lamaran_count')->first();
        return $l ? redirect()->route('employer.pelamar.index', $l) : redirect()->route('employer.lowongan.index')->with('info', 'Belum ada lowongan publik yang memiliki pelamar.');
    }

    public function index(Request $request, Lowongan $lowongan)
    {
        $this->milikSaya($request, $lowongan);
        $lowongan->load('jadwal');
        $lamaran = $lowongan->lamaran()->with(['mahasiswa.user', 'mahasiswa.perguruanTinggi', 'mahasiswa.availability'])->latest('dikirim_pada')->get()
            ->each(fn ($x) => $x->cocok = Jadwal::kecocokan($lowongan->slotKunci(), $lowongan->jadwal_fleksibel, $x->mahasiswa->slotKunci()));
        $terpilih = null;
        if ($request->filled('lamaran')) {
            $terpilih = $lamaran->firstWhere('id', (int) $request->input('lamaran'));
            if ($terpilih && $terpilih->status === 'dikirim') { $terpilih->update(['status' => 'ditinjau']); }
        }
        return view('employer.pelamar', compact('lowongan', 'lamaran', 'terpilih'));
    }

    public function terima(Request $request, Lamaran $lamaran)
    {
        $this->milikSaya($request, $lamaran->lowongan);
        $lamaran->update(['status' => 'diterima']);
        return redirect()->route('employer.pelamar.index', [$lamaran->lowongan_id, 'lamaran' => $lamaran->id])->with('sukses', 'Status lamaran diperbarui menjadi Diterima.');
    }

    public function tolak(Request $request, Lamaran $lamaran)
    {
        $this->milikSaya($request, $lamaran->lowongan);
        $data = $request->validate(['catatan_employer' => 'nullable|string|max:300']);
        $lamaran->update(['status' => 'ditolak', 'catatan_employer' => $data['catatan_employer'] ?? null]);
        return redirect()->route('employer.pelamar.index', $lamaran->lowongan_id)->with('sukses', 'Status lamaran diperbarui menjadi Ditolak.');
    }

    public function cv(Request $request, Lamaran $lamaran)
    {
        $this->milikSaya($request, $lamaran->lowongan);
        abort_unless($lamaran->cv_file && Storage::disk('local')->exists($lamaran->cv_file), 404);
        return Storage::disk('local')->response($lamaran->cv_file, 'cv-' . $lamaran->id . '.pdf', ['Cache-Control' => 'no-store']);
    }

    private function milikSaya(Request $request, Lowongan $lowongan): void
    {
        abort_unless($lowongan->employer_id === $request->user()->employer->id, 403, 'Anda tidak memiliki akses ke data pelamar lowongan ini.');
    }
}
