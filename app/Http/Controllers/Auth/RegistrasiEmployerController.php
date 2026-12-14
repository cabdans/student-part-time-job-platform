<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Employer;
use App\Models\User;
use App\Services\KodeVerifikasi;
use App\Support\Status;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/** EMP-01 Registrasi Employer (K10). */
class RegistrasiEmployerController extends Controller
{
    public function create()
    {
        return view('auth.registrasi-employer');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tipe' => ['required', Rule::in(array_keys(Status::TIPE_EMPLOYER))],
            'nama_usaha' => 'required_unless:tipe,perorangan|nullable|string|min:3|max:100',
            'name' => 'required|string|min:3|max:100',
            'jabatan' => 'nullable|string|max:50',
            'email' => 'required|email|max:255|unique:users,email',
            'telepon' => ['required', 'regex:/^08\d{8,11}$/'],
            'kota' => ['required', Rule::in(Status::KOTA)],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            'persetujuan' => 'accepted',
        ], [
            'nama_usaha.required_unless' => 'Nama usaha wajib diisi untuk tipe UMKM, Startup, dan Perusahaan.',
            'email.unique' => 'Email ini sudah terdaftar. Silakan masuk.',
            'telepon.regex' => 'Nomor telepon harus diawali 08 dan terdiri atas 10–13 digit.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak sama.',
            'persetujuan.accepted' => 'Persetujuan wajib dicentang untuk melanjutkan.',
        ]);

        try {
            $user = DB::transaction(function () use ($data) {
                $user = User::create(['name' => $data['name'], 'email' => strtolower($data['email']), 'password' => $data['password'],
                    'peran' => 'employer', 'status_akun' => 'pending']);
                Employer::create(['user_id' => $user->id, 'tipe' => $data['tipe'], 'nama_usaha' => $data['nama_usaha'] ?? null,
                    'jabatan' => $data['jabatan'] ?? null, 'telepon' => $data['telepon'], 'kota' => $data['kota']]);
                return $user;
            });
        } catch (UniqueConstraintViolationException) {
            return redirect()->route('masuk')->withInput(['email' => $data['email']])->with('info', 'Akun dengan email ini sudah dibuat. Silakan masuk.');
        }
        $terkirim = KodeVerifikasi::kirim($user);
        Auth::login($user);
        $request->session()->regenerate();
        return redirect()->route('verifikasi-email.show')->with($terkirim ? [] : ['peringatan' => KodeVerifikasi::PESAN_GAGAL]);
    }
}
