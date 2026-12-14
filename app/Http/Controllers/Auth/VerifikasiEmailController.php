<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\KodeVerifikasi;
use Illuminate\Http\Request;

/** MHS-02 Verifikasi Email (juga dipakai Employer). */
class VerifikasiEmailController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();
        if ($user->email_verified_at) return redirect($user->beranda());
        return view('auth.verifikasi-email', [
            'user' => $user,
            'sisaDetik' => KodeVerifikasi::sisaDetikKirimUlang($user),
            // Kode hanya ditampilkan di layar saat lokal DAN email belum dikirim sungguhan (MAIL_MAILER=log).
            'kodeLokal' => app()->isLocal() && KodeVerifikasi::modeTanpaKirim() ? $user->kode_verifikasi : null,
            'terkunci' => $user->kode_percobaan >= KodeVerifikasi::MAKS_PERCOBAAN,
        ]);
    }

    public function verify(Request $request)
    {
        $request->validate(['kode' => ['required', 'regex:/^\d{6}$/']], ['kode.regex' => 'Kode verifikasi terdiri atas 6 digit angka.']);
        $user = $request->user();
        if ($user->kode_percobaan >= KodeVerifikasi::MAKS_PERCOBAAN) {
            return back()->withErrors(['kode' => 'Kode verifikasi salah 3 kali. Kirim ulang kode untuk mendapatkan kode baru.']);
        }
        if (! $user->kode_dikirim_pada || $user->kode_dikirim_pada->diffInMinutes(now()) >= KodeVerifikasi::MENIT_BERLAKU) {
            return back()->withErrors(['kode' => 'Kode verifikasi sudah kedaluwarsa. Kirim ulang kode untuk mendapatkan kode baru.']);
        }
        if (! hash_equals((string) $user->kode_verifikasi, $request->input('kode'))) {
            $user->increment('kode_percobaan');
            $sisa = KodeVerifikasi::MAKS_PERCOBAAN - $user->kode_percobaan;
            return back()->withErrors(['kode' => $sisa > 0 ? "Kode verifikasi salah. Sisa percobaan: {$sisa}." : 'Kode verifikasi salah 3 kali. Kirim ulang kode untuk mendapatkan kode baru.']);
        }
        $user->forceFill(['email_verified_at' => now(), 'kode_verifikasi' => null, 'kode_percobaan' => 0])->save();
        if ($user->isMahasiswa()) return redirect()->route('mahasiswa.verifikasi.create')->with('sukses', 'Email kampus berhasil diverifikasi.');
        return redirect()->route('employer.verifikasi.show')->with('sukses', 'Email berhasil diverifikasi. Lanjutkan dengan mengunggah dokumen.');
    }

    public function resend(Request $request)
    {
        $user = $request->user();
        if (KodeVerifikasi::sisaDetikKirimUlang($user) > 0) return back();
        if (! KodeVerifikasi::kirim($user)) return back()->with('peringatan', KodeVerifikasi::PESAN_GAGAL);
        return back()->with('sukses', 'Kode baru telah dikirim. Periksa juga folder spam.');
    }
}
