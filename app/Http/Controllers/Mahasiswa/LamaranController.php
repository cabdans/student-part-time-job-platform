<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Lamaran;
use App\Models\Lowongan;
use App\Support\Jadwal;
use Illuminate\Http\Request;

/** MHS-06 Formulir Lamaran (K6) dan MHS-07 Lamaran Saya (K6, K9). */
class LamaranController extends Controller
{
    public function index(Request $request)
    {
        $lamaran = $request->user()->mahasiswa->lamaran()->with('lowongan.employer.user')->latest('dikirim_pada')->get();
        return view('mahasiswa.lamaran-index', compact('lamaran'));
    }

    public function create(Request $request, Lowongan $lowongan)
    {
        if (! in_array($lowongan->status, ['publik', 'ditutup'], true)) abort(404);
        $m = $request->user()->mahasiswa->load(['availability', 'perguruanTinggi']);
        $lowongan->load(['employer.user', 'jadwal']);
        return view('mahasiswa.lamaran-create', [
            'lowongan' => $lowongan, 'm' => $m,
            'cocok' => Jadwal::kecocokan($lowongan->slotKunci(), $lowongan->jadwal_fleksibel, $m->slotKunci()),
            'halangan' => $this->halangan($request, $lowongan),
        ]);
    }

    public function store(Request $request, Lowongan $lowongan)
    {
        if ($h = $this->halangan($request, $lowongan)) return back()->with('galat', strip_tags($h[1]));
        $data = $request->validate([
            'pesan' => 'required|string|min:50|max:1000',
            'tautan_portofolio' => 'nullable|url:https|max:255',
            'cv' => 'nullable|file|mimes:pdf|max:2048',
            'telepon' => ['required', 'regex:/^08\d{8,11}$/'],
            'persetujuan' => 'accepted',
        ], [
            'pesan.min' => 'Pesan minimal 50 karakter.',
            'tautan_portofolio.url' => 'Tautan harus diawali https://',
            'cv.mimes' => 'Format CV harus PDF.',
            'telepon.regex' => 'Nomor telepon harus diawali 08 dan terdiri atas 10–13 digit.',
            'persetujuan.accepted' => 'Persetujuan berbagi data wajib dicentang.',
        ]);
        $m = $request->user()->mahasiswa;
        $m->update(['telepon' => $data['telepon']]);
        Lamaran::create([
            'lowongan_id' => $lowongan->id, 'mahasiswa_id' => $m->id, 'pesan' => $data['pesan'],
            'tautan_portofolio' => $data['tautan_portofolio'] ?? null,
            'cv_file' => $request->file('cv')?->store('lamaran/cv', 'local'),
            'status' => 'dikirim', 'dikirim_pada' => now(),
        ]);
        return redirect()->route('mahasiswa.lamaran.index')->with('sukses', 'Lamaran berhasil dikirim. Pantau statusnya di halaman ini.');
    }

    /** BR-04: hanya akun Terverifikasi, satu lamaran per lowongan, lowongan masih dibuka. @return array{0:string,1:string}|null */
    private function halangan(Request $request, Lowongan $lowongan): ?array
    {
        $user = $request->user();
        if ($user->status_akun !== 'terverifikasi') return ['warning', 'Lamaran hanya dapat dikirim oleh akun yang sudah diverifikasi Admin.'];
        if ($user->mahasiswa->lamaran()->where('lowongan_id', $lowongan->id)->exists()) {
            return ['info', 'Lamaran untuk lowongan ini sudah pernah dikirim. <a href="' . route('mahasiswa.lamaran.index') . '">Lihat Lamaran Saya</a>'];
        }
        if ($lowongan->status !== 'publik' || $lowongan->batas_lamaran?->lt(today())) return ['info', 'Lowongan ini sudah ditutup dan tidak menerima lamaran baru.'];
        return null;
    }
}
