<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lowongan;
use App\Models\Mahasiswa;
use App\Models\PeriodeSemester;
use App\Models\Verifikasi;

/** ADM-01 Dashboard Admin (K10, K11, K12). */
class DashboardController extends Controller
{
    public function __invoke()
    {
        $periode = PeriodeSemester::aktif();
        $antreanV = Verifikasi::with('user')->where('status', 'pending')->oldest('diajukan_pada')->get();
        $antreanM = Lowongan::with('employer.user')->where('status', 'menunggu_moderasi')->oldest('updated_at')->get();
        $segera = Mahasiswa::whereHas('user', fn ($q) => $q->where('status_akun', 'terverifikasi'))
            ->whereDate('berlaku_sampai', '<=', today()->addDays($periode?->hari_pengingat ?? 14))->count();
        $statistik = [
            ['Verifikasi Mahasiswa menunggu', $antreanV->filter(fn ($v) => $v->user->isMahasiswa())->count(), 'graduation-cap', route('admin.verifikasi.index')],
            ['Verifikasi Employer menunggu', $antreanV->filter(fn ($v) => $v->user->isEmployer())->count(), 'building-2', route('admin.verifikasi.index', ['peran' => 'employer'])],
            ['Lowongan menunggu moderasi', $antreanM->count(), 'clipboard-check', route('admin.moderasi.index')],
            ['Verifikasi berakhir ≤ ' . ($periode?->hari_pengingat ?? 14) . ' hari', $segera, 'calendar-clock', route('admin.eligibilitas.index', ['filter' => 'segera'])],
        ];
        return view('admin.dashboard', ['periode' => $periode, 'statistik' => $statistik, 'antreanV' => $antreanV->take(5), 'antreanM' => $antreanM->take(5)]);
    }
}
