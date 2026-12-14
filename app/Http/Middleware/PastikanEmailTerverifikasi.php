<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** K1: akses fitur hanya setelah email terverifikasi. */
class PastikanEmailTerverifikasi
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user() && ! $request->user()->email_verified_at) {
            return redirect()->route('verifikasi-email.show');
        }
        return $next($request);
    }
}
