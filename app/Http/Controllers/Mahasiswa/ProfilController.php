<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Availability;
use App\Support\Jadwal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/** MHS-08 Profil & Availability (K3, US1 AC 1). */
class ProfilController extends Controller
{
    public function edit(Request $request)
    {
        $m = $request->user()->mahasiswa->load(['availability', 'perguruanTinggi']);
        return view('mahasiswa.profil', ['m' => $m, 'user' => $request->user()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'slot' => 'required|array|min:1',
            'slot.*' => [Rule::in(Jadwal::semuaKunci())],
            'catatan_availability' => 'nullable|string|max:200',
        ], ['slot.required' => 'Pilih minimal satu slot waktu.', 'slot.min' => 'Pilih minimal satu slot waktu.']);
        $m = $request->user()->mahasiswa;
        DB::transaction(function () use ($m, $data) {
            $m->availability()->delete();
            foreach (array_unique($data['slot']) as $k) { [$h, $s] = explode('-', $k); Availability::create(['mahasiswa_id' => $m->id, 'hari' => $h, 'slot' => $s]); }
            $m->update(['catatan_availability' => $data['catatan_availability'] ?? null]);
        });
        return back()->with('sukses', 'Availability berhasil disimpan.');
    }
}
