<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Employer wajib mengirim dokumen verifikasi; Employer Ditolak diarahkan ke halaman Verifikasi Akun. */
class AksesEmployer
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $rute = (string) $request->route()?->getName();
        if (! $user->verifikasi()->exists() && ! str_starts_with($rute, 'employer.verifikasi')) {
            return redirect()->route('employer.verifikasi.show');
        }
        if ($user->status_akun === 'ditolak' && (str_starts_with($rute, 'employer.lowongan.create') || str_starts_with($rute, 'employer.lowongan.store')
            || str_starts_with($rute, 'employer.lowongan.edit') || str_starts_with($rute, 'employer.lowongan.update') || str_starts_with($rute, 'employer.pelamar'))) {
            return redirect()->route('employer.verifikasi.show')->with('galat', 'Verifikasi akun ditolak. Lihat alasan dan ajukan ulang di halaman Verifikasi Akun.');
        }
        return $next($request);
    }
}
