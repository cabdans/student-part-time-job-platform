<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Models\Verifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** EMP-02 Verifikasi Employer (K10, UC1 AF2 langkah 5, US3 AC 10). */
class VerifikasiController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();
        $e = $user->employer;
        $riwayat = $user->verifikasi()->get();
        $terakhir = $riwayat->first();
        $bolehKirim = ! $terakhir || $terakhir->status === 'ditolak';
        $onboarding = ! $terakhir;
        return view('employer.verifikasi', compact('user', 'e', 'riwayat', 'terakhir', 'bolehKirim', 'onboarding'));
    }

    public function store(Request $request)
    {
        $user = $request->user();
        $e = $user->employer;
        $terakhir = $user->verifikasi()->first();
        if ($terakhir && $terakhir->status !== 'ditolak') return redirect()->route('employer.verifikasi.show');
        $perorangan = $e->tipe === 'perorangan';
        $data = $request->validate([
            'nib' => $perorangan ? 'nullable' : 'required|digits:13',
            'alamat' => 'required|string|min:10|max:300',
            'situs_web' => 'nullable|url:https|max:255',
            'dokumen' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'deskripsi_kebutuhan' => 'nullable|string|max:300',
        ], [
            'nib.digits' => 'NIB harus terdiri atas 13 digit angka.',
            'dokumen.required' => $perorangan ? 'Dokumen identitas penanggung jawab wajib diunggah.' : 'Dokumen legalitas wajib diunggah.',
            'dokumen.mimes' => 'Format file harus JPG, PNG, atau PDF.',
            'situs_web.url' => 'Tautan harus diawali https://',
        ]);
        DB::transaction(function () use ($request, $user, $e, $data, $perorangan) {
            $e->update(['nib' => $perorangan ? null : $data['nib'], 'alamat' => $data['alamat'], 'situs_web' => $data['situs_web'] ?? null,
                'deskripsi_kebutuhan' => $data['deskripsi_kebutuhan'] ?? null]);
            Verifikasi::create(['user_id' => $user->id, 'jenis' => 'awal', 'status' => 'pending', 'diajukan_pada' => now(),
                'dokumen_legalitas_file' => $request->file('dokumen')->store('verifikasi/legalitas', 'local')]);
            $user->forceFill(['status_akun' => 'pending'])->save();
        });
        return redirect()->route('employer.dashboard')->with('sukses', 'Dokumen terkirim. Status akun: Pending sampai ditinjau Admin.');
    }
}
