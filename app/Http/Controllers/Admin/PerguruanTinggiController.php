<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PerguruanTinggi;
use App\Support\Kampus;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** ADM-06 Kelola Perguruan Tinggi & domain email kampus (dipakai validasi registrasi MHS-01). */
class PerguruanTinggiController extends Controller
{
    public function index(Request $request)
    {
        $jenis = in_array($request->input('jenis'), ['negeri', 'swasta']) ? $request->input('jenis') : 'semua';
        $q = trim((string) $request->input('q'));
        $daftar = PerguruanTinggi::withCount('mahasiswa')
            ->when($jenis !== 'semua', fn ($x) => $x->where('jenis', $jenis))
            ->when($q !== '', fn ($x) => $x->where(fn ($y) => $y->where('nama', 'like', "%{$q}%")->orWhere('singkatan', 'like', "%{$q}%")->orWhere('domain_email', 'like', "%{$q}%")))
            ->orderBy('jenis')->orderBy('nama')->get();
        $ubah = $request->filled('ubah') ? PerguruanTinggi::find($request->input('ubah')) : null;
        return view('admin.perguruan-tinggi', compact('daftar', 'jenis', 'q', 'ubah'));
    }

    public function store(Request $request)
    {
        PerguruanTinggi::create($this->validasi($request));
        return redirect()->route('admin.pt.index')->with('sukses', 'Perguruan tinggi ditambahkan. Mahasiswanya sudah bisa mendaftar dengan email kampus tersebut.');
    }

    public function update(Request $request, PerguruanTinggi $pt)
    {
        $pt->update($this->validasi($request, $pt));
        return redirect()->route('admin.pt.index')->with('sukses', "Data {$pt->nama} diperbarui.");
    }

    public function destroy(PerguruanTinggi $pt)
    {
        if ($pt->mahasiswa()->exists()) {
            return back()->with('galat', "{$pt->nama} tidak bisa dihapus karena sudah dipakai akun mahasiswa.");
        }
        $pt->delete();
        return back()->with('sukses', "{$pt->nama} dihapus dari daftar.");
    }

    private function validasi(Request $request, ?PerguruanTinggi $pt = null): array
    {
        $request->merge(['domain_email' => implode(', ', Kampus::pecahDomain($request->input('domain_email')))]);
        $data = $request->validate([
            'nama' => ['required', 'string', 'min:5', 'max:150', Rule::unique('perguruan_tinggi', 'nama')->ignore($pt)],
            'singkatan' => 'nullable|string|max:30',
            'jenis' => ['required', Rule::in(['negeri', 'swasta'])],
            'domain_email' => ['required', 'string', 'max:255', function ($attr, $val, $fail) {
                foreach (Kampus::pecahDomain($val) as $d) {
                    if (! preg_match('/^(?=.{4,100}$)([a-z0-9]([a-z0-9-]*[a-z0-9])?\.)+[a-z]{2,}$/', $d)) return $fail("Domain \"{$d}\" tidak valid. Tulis tanpa @, mis. widyatama.ac.id.");
                    if (Kampus::emailPribadi('x@' . $d)) return $fail("{$d} adalah penyedia email umum, bukan domain kampus.");
                }
            }],
        ], [
            'nama.unique' => 'Perguruan tinggi dengan nama ini sudah ada.',
            'domain_email.required' => 'Isi minimal satu domain email kampus.',
        ], ['domain_email' => 'domain email', 'jenis' => 'jenis']);
        return $data;
    }
}
