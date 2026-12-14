<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/** Login/logout API memakai token Laravel Sanctum (untuk mobile app / Postman). */
class AuthController extends Controller
{
    /** POST /api/login */
    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
            'nama_perangkat' => 'nullable|string|max:60',
        ]);

        $user = User::where('email', $data['email'])->first();
        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return response()->json(['message' => 'Email atau kata sandi salah.'], 401);
        }
        if (! $user->email_verified_at) {
            return response()->json(['message' => 'Email belum diverifikasi. Selesaikan verifikasi email lewat website terlebih dahulu.'], 403);
        }

        $token = $user->createToken($data['nama_perangkat'] ?? 'postman')->plainTextToken;

        return response()->json([
            'message' => 'Berhasil masuk.',
            'token_type' => 'Bearer',
            'token' => $token,
            'user' => $this->profil($user),
        ]);
    }

    /** GET /api/me */
    public function me(Request $request)
    {
        return response()->json(['data' => $this->profil($request->user())]);
    }

    /** POST /api/logout — hanya mencabut token yang sedang dipakai. */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Berhasil keluar. Token sudah tidak berlaku.']);
    }

    private function profil(User $user): array
    {
        return [
            'id' => $user->id,
            'nama' => $user->name,
            'email' => $user->email,
            'peran' => $user->peran,
            'status_akun' => $user->status_akun,
        ];
    }
}
