<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** UMM-02 Masuk. */
class MasukController extends Controller
{
    public function create()
    {
        $akunDemo = app()->isLocal() ? User::whereIn('email', [
            'reza.pratama@widyatama.ac.id', 'fajar.hidayat@widyatama.ac.id', 'sinta.maharani@widyatama.ac.id',
            'lulu.chandra@bimbelcerdasprima.test', 'ratna@tokokueratna.test', 'admin@sptjp.test', 'kingcahya@sptjp.test',
        ])->get() : collect();
        return view('auth.masuk', compact('akunDemo'));
    }

    public function store(Request $request)
    {
        $data = $request->validate(['email' => 'required|email', 'password' => 'required|string|min:8'],
            ['password.min' => 'Kata sandi minimal 8 karakter.']);
        if (! Auth::attempt($data, $request->boolean('ingat'))) {
            return back()->withInput($request->only('email'))->with('galat', 'Email atau kata sandi salah. Periksa kembali lalu coba lagi.');
        }
        $request->session()->regenerate();
        return $this->arahkan($request->user());
    }

    /** Masuk cepat untuk presentasi — hanya aktif saat APP_ENV=local. */
    public function demo(Request $request)
    {
        abort_unless(app()->isLocal(), 404);
        $user = User::where('email', $request->input('email'))->firstOrFail();
        Auth::login($user);
        $request->session()->regenerate();
        return $this->arahkan($user);
    }

    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('beranda');
    }

    private function arahkan(User $user)
    {
        if ($user->isMahasiswa() && $user->status_akun === 'kedaluwarsa') {
            return redirect()->route('mahasiswa.status.show')->with('peringatan', 'Masa verifikasi status mahasiswa telah berakhir. Lakukan verifikasi ulang untuk melanjutkan.');
        }
        return redirect()->intended($user->beranda());
    }
}
