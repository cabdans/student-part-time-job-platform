<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PerguruanTinggiResource;
use App\Models\PerguruanTinggi;
use App\Support\Kampus;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * CRUD data master Perguruan Tinggi via API (padanan ADM-06 di web).
 * GET publik (dipakai dropdown registrasi); POST/PUT/PATCH/DELETE khusus Admin.
 */
class PerguruanTinggiController extends Controller
{
    /** GET /api/perguruan-tinggi?jenis=negeri|swasta&q=kata */
    public function index(Request $request)
    {
        $jenis = $request->input('jenis');
        $q = trim((string) $request->input('q'));

        $daftar = PerguruanTinggi::withCount('mahasiswa')
            ->when(in_array($jenis, ['negeri', 'swasta'], true), fn ($x) => $x->where('jenis', $jenis))
            ->when($q !== '', fn ($x) => $x->where(fn ($y) => $y->where('nama', 'like', "%{$q}%")
                ->orWhere('singkatan', 'like', "%{$q}%")->orWhere('domain_email', 'like', "%{$q}%")))
            ->orderBy('jenis')->orderBy('nama')->get();

        return PerguruanTinggiResource::collection($daftar);
    }

    /** GET /api/perguruan-tinggi/{id} */
    public function show(PerguruanTinggi $pt)
    {
        return new PerguruanTinggiResource($pt->loadCount('mahasiswa'));
    }

    /** POST /api/perguruan-tinggi — tambah data baru (201 Created). */
    public function store(Request $request)
    {
        $pt = PerguruanTinggi::create($this->validasi($request));
        return (new PerguruanTinggiResource($pt))
            ->additional(['message' => 'Perguruan tinggi ditambahkan.'])
            ->response()->setStatusCode(201);
    }

    /** PUT /api/perguruan-tinggi/{id} — ganti SELURUH data; semua field wajib dikirim. */
    public function update(Request $request, PerguruanTinggi $pt)
    {
        $data = $this->validasi($request, $pt);
        $data += ['singkatan' => null]; // PUT = penggantian penuh: field opsional yang tidak dikirim dikosongkan
        $pt->update($data);
        return (new PerguruanTinggiResource($pt))->additional(['message' => "Data {$pt->nama} diganti (PUT)."]);
    }

    /** PATCH /api/perguruan-tinggi/{id} — ubah SEBAGIAN; hanya field yang dikirim yang berubah. */
    public function patch(Request $request, PerguruanTinggi $pt)
    {
        if (! $request->hasAny(['nama', 'singkatan', 'jenis', 'domain_email'])) {
            return response()->json(['message' => 'Kirim minimal satu field: nama, singkatan, jenis, atau domain_email.'], 422);
        }
        $pt->update($this->validasi($request, $pt, sebagian: true));
        return (new PerguruanTinggiResource($pt))->additional(['message' => "Data {$pt->nama} diperbarui sebagian (PATCH)."]);
    }

    /** DELETE /api/perguruan-tinggi/{id} — ditolak (409) bila masih dipakai akun mahasiswa. */
    public function destroy(PerguruanTinggi $pt)
    {
        if ($pt->mahasiswa()->exists()) {
            return response()->json(['message' => "{$pt->nama} tidak bisa dihapus karena sudah dipakai akun mahasiswa."], 409);
        }
        $nama = $pt->nama;
        $pt->delete();
        return response()->json(['message' => "{$nama} dihapus."]);
    }

    /** Aturan sama dengan web (Admin\PerguruanTinggiController); mode sebagian dipakai PATCH. */
    private function validasi(Request $request, ?PerguruanTinggi $pt = null, bool $sebagian = false): array
    {
        if ($request->has('domain_email')) {
            $request->merge(['domain_email' => implode(', ', Kampus::pecahDomain($request->input('domain_email')))]);
        }
        $wajib = $sebagian ? 'sometimes' : 'required';

        return $request->validate([
            'nama' => [$wajib, 'string', 'min:5', 'max:150', Rule::unique('perguruan_tinggi', 'nama')->ignore($pt)],
            'singkatan' => ['sometimes', 'nullable', 'string', 'max:30'],
            'jenis' => [$wajib, Rule::in(['negeri', 'swasta'])],
            'domain_email' => [$wajib, 'string', 'max:255', function ($attr, $val, $fail) {
                foreach (Kampus::pecahDomain($val) as $d) {
                    if (! preg_match('/^(?=.{4,100}$)([a-z0-9]([a-z0-9-]*[a-z0-9])?\.)+[a-z]{2,}$/', $d)) return $fail("Domain \"{$d}\" tidak valid. Tulis tanpa @, mis. widyatama.ac.id.");
                    if (Kampus::emailPribadi('x@' . $d)) return $fail("{$d} adalah penyedia email umum, bukan domain kampus.");
                }
            }],
        ], [
            'nama.unique' => 'Perguruan tinggi dengan nama ini sudah ada.',
            'domain_email.required' => 'Isi minimal satu domain email kampus.',
        ], ['domain_email' => 'domain email', 'jenis' => 'jenis']);
    }
}
