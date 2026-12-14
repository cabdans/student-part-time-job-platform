<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lowongan;
use App\Support\Status;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** ADM-04 Moderasi Lowongan (K11, K14, K5, US3 AC 9). */
class ModerasiController extends Controller
{
    public function index(Request $request)
    {
        $tab = in_array($request->input('tab'), ['publik', 'ditolak']) ? $request->input('tab') : 'menunggu_moderasi';
        $terpilih = $request->filled('lowongan') ? Lowongan::with(['employer.user', 'jadwal'])->find($request->input('lowongan')) : null;
        if ($terpilih && ! $request->filled('tab')) $tab = in_array($terpilih->status, ['publik', 'ditolak']) ? $terpilih->status : 'menunggu_moderasi';
        $daftar = Lowongan::with('employer.user')->where('status', $tab)->oldest('updated_at')->get();
        if (! $terpilih || $terpilih->status !== $tab) $terpilih = $daftar->first()?->load('jadwal');
        $jumlah = Lowongan::selectRaw('status, count(*) n')->groupBy('status')->pluck('n', 'status');
        return view('admin.moderasi', ['tab' => $tab, 'daftar' => $daftar, 'l' => $terpilih, 'jumlah' => $jumlah, 'alasan' => Status::ALASAN_MODERASI]);
    }

    public function setujui(Request $request, Lowongan $lowongan)
    {
        abort_unless($lowongan->status === 'menunggu_moderasi', 403);
        $request->validate(['cek' => 'required|array|size:4'], ['cek.required' => 'Centang seluruh daftar periksa sebelum menyetujui.', 'cek.size' => 'Centang seluruh daftar periksa sebelum menyetujui.']);
        $lowongan->status = 'publik';
        $lowongan->dimoderasi_oleh = $request->user()->admin->id;
        $lowongan->dimoderasi_pada = now();
        $lowongan->dipublikasikan_pada = now();
        $lowongan->alasan_penolakan = null;
        $lowongan->save();
        return redirect()->route('admin.moderasi.index')->with('sukses', 'Lowongan disetujui dan kini tampil kepada mahasiswa.');
    }

    public function tolak(Request $request, Lowongan $lowongan)
    {
        abort_unless(in_array($lowongan->status, ['menunggu_moderasi', 'publik']), 403);
        $tutup = $lowongan->status === 'publik';
        $data = $request->validate([
            'alasan' => ['required', Rule::in(Status::ALASAN_MODERASI)],
            'catatan' => ['nullable', 'string', 'max:300', Rule::requiredIf(fn () => $request->input('alasan') === 'Lainnya')],
        ], ['alasan.required' => $tutup ? 'Pilih alasan.' : 'Pilih alasan penolakan.', 'catatan.required' => 'Catatan wajib diisi bila alasan Lainnya.']);
        $lowongan->status = $tutup ? 'ditutup' : 'ditolak';
        $lowongan->alasan_penolakan = trim($data['alasan'] . (($data['catatan'] ?? '') ? ': ' . $data['catatan'] : ''));
        $lowongan->dimoderasi_oleh = $request->user()->admin->id;
        $lowongan->dimoderasi_pada = now();
        $lowongan->save();
        return redirect()->route('admin.moderasi.index', ['tab' => $tutup ? 'publik' : 'menunggu_moderasi'])
            ->with('sukses', $tutup ? 'Lowongan ditutup dan tidak lagi tampil kepada mahasiswa.' : 'Lowongan ditolak. Employer dapat memperbaiki dan mengajukan ulang.');
    }
}
