<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Models\Lamaran;
use Illuminate\Http\Request;

/** EMP-03 Dashboard Employer (K7, K9, K10). */
class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $e = $request->user()->employer;
        $lowongan = $e->lowongan()->withCount('lamaran')->latest('updated_at')->get();
        $statistik = [
            ['Lowongan Publik', $lowongan->where('status', 'publik')->count(), 'badge-check', route('employer.lowongan.index', ['tab' => 'publik'])],
            ['Menunggu moderasi', $lowongan->where('status', 'menunggu_moderasi')->count(), 'clock', route('employer.lowongan.index', ['tab' => 'menunggu_moderasi'])],
            ['Draft', $lowongan->where('status', 'draft')->count(), 'file-pen', route('employer.lowongan.index', ['tab' => 'draft'])],
            ['Pelamar baru', Lamaran::whereIn('lowongan_id', $lowongan->pluck('id'))->where('status', 'dikirim')->count(), 'users', route('employer.pelamar.pintasan')],
        ];
        return view('employer.dashboard', ['e' => $e, 'user' => $request->user(), 'terbaru' => $lowongan->take(5), 'statistik' => $statistik]);
    }
}
