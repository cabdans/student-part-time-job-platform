<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Lowongan;
use App\Support\Jadwal;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

/** MHS-04 Cari Lowongan (K2, K3, K5, K14, US1) dan MHS-05 Detail Lowongan (K4, K5, US2). */
class LowonganController extends Controller
{
    private const PER_HALAMAN = 10;

    public function index(Request $request)
    {
        $m = $request->user()->mahasiswa->load('availability');
        $avail = $m->slotKunci();
        $difilter = $request->has('f');
        $f = [
            'q' => trim((string) $request->input('q', '')),
            'lokasi' => (string) $request->input('lokasi', ''),
            'jenis' => (array) $request->input('jenis', []),
            'sistem' => (array) $request->input('sistem', []),
            'cocok' => $avail ? ($difilter ? $request->boolean('cocok') : true) : false,
            'urut' => in_array($request->input('urut'), ['terbaru', 'gaji', 'batas']) ? $request->input('urut') : 'terbaru',
        ];

        $q = Lowongan::tampil()->with(['employer.user', 'jadwal']);
        if ($f['q'] !== '') {
            $q->where(fn ($w) => $w->where('posisi', 'like', "%{$f['q']}%")->orWhere('job_desk', 'like', "%{$f['q']}%")
                ->orWhereHas('employer', fn ($e) => $e->where('nama_usaha', 'like', "%{$f['q']}%")));
        }
        if ($f['lokasi'] === 'remote') $q->where('sistem_kerja', 'remote');
        elseif ($f['lokasi'] !== '') $q->where('kota', $f['lokasi'])->where('sistem_kerja', '!=', 'remote');
        if ($f['jenis']) $q->whereIn('jenis_kerja', $f['jenis']);
        if ($f['sistem']) $q->whereIn('sistem_kerja', $f['sistem']);

        $hasil = $q->get()->map(function ($l) use ($avail) { $l->cocok = Jadwal::kecocokan($l->slotKunci(), $l->jadwal_fleksibel, $avail); return $l; });
        if ($f['cocok']) $hasil = $hasil->filter(fn ($l) => in_array($l->cocok['tipe'], ['full', 'flex']));
        $perJam = fn ($l) => ['jam' => 1, 'hari' => 1 / 8, 'bulan' => 1 / 160, 'proyek' => 1 / 40][$l->satuan_gaji] * ($l->gaji_maks ?: $l->gaji_min);
        $hasil = (match ($f['urut']) {
            'gaji' => $hasil->sortByDesc($perJam),
            'batas' => $hasil->sortBy(fn ($l) => $l->batas_lamaran),
            default => $hasil->sortByDesc(fn ($l) => $l->dipublikasikan_pada),
        })->values();

        $hal = LengthAwarePaginator::resolveCurrentPage();
        $lowongan = new LengthAwarePaginator($hasil->forPage($hal, self::PER_HALAMAN)->values(), $hasil->count(), self::PER_HALAMAN, $hal,
            ['path' => $request->url(), 'query' => $request->query()]);

        $kota = Lowongan::tampil()->where('sistem_kerja', '!=', 'remote')->distinct()->orderBy('kota')->pluck('kota');
        return view('mahasiswa.lowongan-index', compact('lowongan', 'f', 'avail', 'kota', 'm'));
    }

    public function show(Request $request, Lowongan $lowongan)
    {
        if (! in_array($lowongan->status, ['publik', 'ditutup'], true)) abort(404, 'Lowongan tidak ditemukan atau sudah tidak tersedia.');
        $lowongan->load(['employer.user', 'jadwal']);
        $m = $request->user()->mahasiswa->load('availability');
        $avail = $m->slotKunci();
        $cocok = Jadwal::kecocokan($lowongan->slotKunci(), $lowongan->jadwal_fleksibel, $avail);
        $lamaran = $m->lamaran()->where('lowongan_id', $lowongan->id)->first();
        $ditutup = $lowongan->status === 'ditutup' || $lowongan->batas_lamaran?->lt(today());
        return view('mahasiswa.lowongan-show', compact('lowongan', 'avail', 'cocok', 'lamaran', 'ditutup'));
    }
}
