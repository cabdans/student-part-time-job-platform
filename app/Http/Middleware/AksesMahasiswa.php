<?php

namespace App\Http\Middleware;

use App\Services\Pemeliharaan;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Aturan akses Mahasiswa per status akun:
 * - BR-08: status Terverifikasi yang melewati berlaku_sampai langsung diubah menjadi Kedaluwarsa (K12, K13).
 * - Belum mengirim data verifikasi → diarahkan ke MHS-03.
 * - BR-05: Kedaluwarsa/Ditolak hanya boleh membuka Lamaran Saya, Profil & Availability, dan Status Akses.
 */
class AksesMahasiswa
{
    private const BOLEH_TERBATAS = ['mahasiswa.lamaran.index', 'mahasiswa.profil.edit', 'mahasiswa.profil.update', 'mahasiswa.status.show', 'mahasiswa.status.reverifikasi'];

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        Pemeliharaan::cekMahasiswa($user);
        $rute = $request->route()?->getName();

        if (! $user->verifikasi()->exists() && ! str_starts_with((string) $rute, 'mahasiswa.verifikasi')) {
            return redirect()->route('mahasiswa.verifikasi.create');
        }

        $boleh = self::BOLEH_TERBATAS;
        if ($user->status_akun === 'ditolak') $boleh = array_merge($boleh, ['mahasiswa.verifikasi.create', 'mahasiswa.verifikasi.store']);

        if (in_array($user->status_akun, ['kedaluwarsa', 'ditolak'], true) && ! in_array($rute, $boleh, true)) {
            return redirect()->route('mahasiswa.status.show')->with('peringatan', $user->status_akun === 'kedaluwarsa'
                ? 'Masa verifikasi status mahasiswa telah berakhir. Lakukan verifikasi ulang untuk melanjutkan.'
                : 'Verifikasi akun ditolak. Perbaiki data lalu ajukan ulang.');
        }
        return $next($request);
    }
}
