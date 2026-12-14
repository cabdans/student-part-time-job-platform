<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Models\PerguruanTinggi;
use App\Models\User;
use App\Services\KodeVerifikasi;
use App\Support\Kampus;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;

/** MHS-01 Registrasi Mahasiswa (K1). */
class RegistrasiMahasiswaController extends Controller
{
    public function create()
    {
        $pt = PerguruanTinggi::orderBy('nama')->get();
        return view('auth.registrasi-mahasiswa', [
            'opsiPt' => PerguruanTinggi::opsiBerkelompok($pt),
            'domainPt' => $pt->mapWithKeys(fn ($p) => [$p->id => $p->daftarDomain()]),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|min:3|max:100|regex:/^[\pL\s\'.-]+$/u',
            'perguruan_tinggi_id' => 'required|exists:perguruan_tinggi,id',
            'email' => ['required', 'email', 'max:255', 'unique:users,email', function ($attr, $val, $fail) use ($request) {
                if (Kampus::emailPribadi($val)) {
                    return $fail('Gunakan email kampus. Email pribadi (mis. Gmail) tidak dapat digunakan.');
                }
                $pt = PerguruanTinggi::find($request->input('perguruan_tinggi_id'));
                if ($pt && ! $pt->cocokDomain($val)) {
                    $fail('Domain email tidak sesuai dengan ' . $pt->nama . '. Gunakan email berakhiran @' . implode(' / @', $pt->daftarDomain()) . '.');
                }
            }],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            'persetujuan' => 'accepted',
        ], [
            'name.regex' => 'Nama hanya boleh berisi huruf, spasi, dan apostrof.',
            'perguruan_tinggi_id.required' => 'Pilih perguruan tinggi.',
            'email.unique' => 'Email ini sudah terdaftar. Silakan masuk.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak sama.',
            'persetujuan.accepted' => 'Persetujuan pemrosesan data wajib dicentang untuk melanjutkan.',
        ]);

        try {
            $user = DB::transaction(function () use ($data) {
                $user = User::create(['name' => $data['name'], 'email' => strtolower($data['email']), 'password' => $data['password'],
                    'peran' => 'mahasiswa', 'status_akun' => 'pending']);
                Mahasiswa::create(['user_id' => $user->id, 'perguruan_tinggi_id' => $data['perguruan_tinggi_id']]);
                return $user;
            });
        } catch (UniqueConstraintViolationException) {
            // Formulir terkirim dua kali (klik ganda) — akun sudah dibuat oleh kiriman pertama.
            return redirect()->route('masuk')->withInput(['email' => $data['email']])->with('info', 'Akun dengan email ini sudah dibuat. Silakan masuk.');
        }
        $terkirim = KodeVerifikasi::kirim($user);
        Auth::login($user);
        $request->session()->regenerate();
        return redirect()->route('verifikasi-email.show')->with($terkirim ? [] : ['peringatan' => KodeVerifikasi::PESAN_GAGAL]);
    }
}
