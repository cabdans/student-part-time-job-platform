<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Models\JadwalLowongan;
use App\Models\Lowongan;
use App\Support\Jadwal;
use App\Support\Status;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

/**
 * EMP-04 Formulir Lowongan (UC1 Main Flow, AF1, AF2; US3 AC 1–10) dan EMP-05 Lowongan Saya.
 * BR-09: tidak bisa publikasi bila field wajib kosong. BR-10: tidak bisa publikasi bila Employer belum Terverifikasi.
 */
class LowonganController extends Controller
{
    public const LABEL = [
        'posisi' => 'Posisi', 'job_desk' => 'Job desk', 'jenis_kerja' => 'Jenis kerja', 'sistem_kerja' => 'Sistem kerja', 'kota' => 'Kota',
        'alamat_kerja' => 'Alamat/area kerja', 'jadwal' => 'Jadwal kerja', 'durasi_nilai' => 'Durasi pekerjaan', 'durasi_satuan' => 'Satuan durasi',
        'beban_kerja_jam_minggu' => 'Beban kerja', 'gaji_min' => 'Gaji minimum', 'gaji_maks' => 'Gaji maksimum', 'satuan_gaji' => 'Satuan gaji',
        'kriteria' => 'Kriteria kandidat', 'jenjang_diterima' => 'Jenjang yang diterima', 'batas_lamaran' => 'Batas lamaran',
    ];

    public function index(Request $request)
    {
        $e = $request->user()->employer;
        $lowongan = $e->lowongan()->withCount('lamaran')->latest('updated_at')->get();
        $tab = in_array($request->input('tab'), ['draft', 'menunggu_moderasi', 'publik', 'ditolak', 'ditutup']) ? $request->input('tab') : 'semua';
        return view('employer.lowongan-index', compact('lowongan', 'tab'));
    }

    public function create(Request $request)
    {
        return view('employer.lowongan-form', ['l' => new Lowongan(['jadwal_fleksibel' => false, 'durasi_satuan' => 'bulan', 'satuan_gaji' => 'jam']),
            'jadwal' => [], 'e' => $request->user()->employer, 'user' => $request->user()]);
    }

    public function store(Request $request)
    {
        return $this->simpan($request, new Lowongan());
    }

    public function edit(Request $request, Lowongan $lowongan)
    {
        $this->milikSaya($request, $lowongan);
        abort_if($lowongan->status === 'ditutup', 403, 'Lowongan yang sudah ditutup tidak dapat diubah.');
        return view('employer.lowongan-form', ['l' => $lowongan, 'jadwal' => $lowongan->load('jadwal')->slotKunci(),
            'e' => $request->user()->employer, 'user' => $request->user()]);
    }

    public function update(Request $request, Lowongan $lowongan)
    {
        $this->milikSaya($request, $lowongan);
        abort_if($lowongan->status === 'ditutup', 403);
        return $this->simpan($request, $lowongan);
    }

    public function tutup(Request $request, Lowongan $lowongan)
    {
        $this->milikSaya($request, $lowongan);
        if ($lowongan->status === 'publik') { $lowongan->status = 'ditutup'; $lowongan->save(); }
        return redirect()->route('employer.lowongan.index', ['tab' => 'ditutup'])->with('sukses', 'Lowongan ditutup.');
    }

    public function destroy(Request $request, Lowongan $lowongan)
    {
        $this->milikSaya($request, $lowongan);
        abort_unless($lowongan->status === 'draft', 403, 'Hanya draft yang dapat dihapus.');
        $lowongan->delete();
        return redirect()->route('employer.lowongan.index', ['tab' => 'draft'])->with('sukses', 'Draft dihapus.');
    }

    private function milikSaya(Request $request, Lowongan $lowongan): void
    {
        abort_unless($lowongan->employer_id === $request->user()->employer->id, 403, 'Anda tidak memiliki akses ke lowongan ini.');
    }

    private function simpan(Request $request, Lowongan $l)
    {
        $user = $request->user();
        $publikasi = $request->input('aksi') === 'publikasi';
        $besok = today()->addDay()->toDateString();
        $maks = today()->addDays(60)->toDateString();

        // Aturan tipe data berlaku untuk draft maupun publikasi; aturan wajib hanya saat publikasi (BR-09, BR-11).
        $wajib = $publikasi ? 'required' : 'nullable';
        $aturan = [
            'posisi' => [$wajib, 'string', 'min:5', 'max:80'],
            'job_desk' => [$wajib, 'string', 'min:50', 'max:2000'],
            'jenis_kerja' => [$wajib, Rule::in(array_keys(Status::JENIS_KERJA))],
            'sistem_kerja' => [$wajib, Rule::in(array_keys(Status::SISTEM_KERJA))],
            'kota' => [$wajib, Rule::in(Status::KOTA)],
            'alamat_kerja' => [$publikasi ? 'required_unless:sistem_kerja,remote' : 'nullable', 'nullable', 'string', 'min:5', 'max:150'],
            'jadwal_fleksibel' => ['nullable', 'boolean'],
            'jadwal' => [$publikasi ? 'required_without:jadwal_fleksibel' : 'nullable', 'array'],
            'jadwal.*' => [Rule::in(Jadwal::semuaKunci())],
            'durasi_nilai' => [$wajib, 'integer', 'min:1', 'max:180'],
            'durasi_satuan' => [$wajib, Rule::in(['hari', 'minggu', 'bulan'])],
            'beban_kerja_jam_minggu' => [$wajib, 'integer', 'between:1,40'],
            'gaji_min' => [$wajib, 'integer', 'min:1000', 'max:100000000'],
            'gaji_maks' => ['nullable', 'integer', 'gte:gaji_min'],
            'satuan_gaji' => [$wajib, Rule::in(array_keys(Status::SATUAN_GAJI))],
            'kriteria' => [$wajib, 'string', 'min:20', 'max:1000'],
            'jenjang_diterima' => ['nullable', 'array'],
            'jenjang_diterima.*' => [Rule::in(['D3', 'D4', 'S1'])],
            'batas_lamaran' => [$wajib, 'date', 'after_or_equal:' . $besok, 'before_or_equal:' . $maks],
        ];
        $pesan = [
            'jadwal.required_without' => 'Pilih minimal satu slot jadwal atau centang Jadwal fleksibel.',
            'gaji_maks.gte' => 'Gaji maksimum tidak boleh lebih kecil dari gaji minimum.',
            'gaji_min.min' => 'Gaji harus angka Rupiah yang wajar (minimal Rp1.000).',
            'batas_lamaran.after_or_equal' => 'Batas lamaran paling cepat besok.',
            'batas_lamaran.before_or_equal' => 'Batas lamaran paling lambat 60 hari dari hari ini.',
            'beban_kerja_jam_minggu.between' => 'Beban kerja harus antara 1 dan 40 jam/minggu.',
        ];
        $v = Validator::make($request->all(), $aturan, $pesan, self::LABEL);
        $v->after(function ($v) use ($request) {
            $flex = $request->boolean('jadwal_fleksibel');
            $jam = Jadwal::totalJam((array) $request->input('jadwal', []));
            if (! $flex && $jam > 0 && (int) $request->input('beban_kerja_jam_minggu') > $jam) {
                $v->errors()->add('beban_kerja_jam_minggu', "Beban kerja melebihi total jam pada jadwal yang dipilih (maks. {$jam} jam/minggu).");
            }
            $n = (int) $request->input('durasi_nilai');
            $hari = match ($request->input('durasi_satuan')) { 'hari' => $n, 'minggu' => $n * 7, default => $n * 30 };
            if ($n && $hari > 183) $v->errors()->add('durasi_nilai', 'Durasi maksimal 6 bulan (proyek jangka pendek).');
        });
        if ($v->fails()) {
            // AF1: kembali ke formulir, tampilkan field yang harus dilengkapi.
            return back()->withErrors($v)->withInput()->with('af1', $publikasi);
        }
        $d = $v->validated();
        $flex = $request->boolean('jadwal_fleksibel');
        $alamat = $d['alamat_kerja'] ?? null;
        $area = $alamat && str_contains($alamat, ',') ? trim(explode(',', $alamat)[1]) : null;

        $sebelumnya = $l->status;
        DB::transaction(function () use ($l, $d, $flex, $alamat, $area, $user, $publikasi, $request) {
            $l->fill(collect($d)->only(['posisi', 'job_desk', 'jenis_kerja', 'sistem_kerja', 'kota', 'durasi_nilai', 'durasi_satuan',
                'beban_kerja_jam_minggu', 'gaji_min', 'gaji_maks', 'satuan_gaji', 'kriteria', 'batas_lamaran'])->all());
            $l->alamat_kerja = ($d['sistem_kerja'] ?? null) === 'remote' ? null : $alamat;
            $l->area = ($d['sistem_kerja'] ?? null) === 'remote' ? null : ($area && strcasecmp($area, (string) ($d['kota'] ?? '')) ? $area : null);
            $l->jadwal_fleksibel = $flex;
            $l->jenjang_diterima = ! empty($d['jenjang_diterima']) ? array_values($d['jenjang_diterima']) : null;
            $l->employer_id = $user->employer->id;
            // AF2: Employer belum terverifikasi → publikasi ditolak, lowongan disimpan sebagai draft.
            $l->status = $publikasi && $user->terverifikasi() ? 'menunggu_moderasi' : 'draft';
            $l->alasan_penolakan = null;
            $l->save();
            $l->jadwal()->delete();
            if (! $flex) foreach (array_unique((array) $request->input('jadwal', [])) as $k) {
                [$h, $s] = explode('-', $k);
                JadwalLowongan::create(['lowongan_id' => $l->id, 'hari' => $h, 'slot' => $s]);
            }
        });

        if ($publikasi && ! $user->terverifikasi()) {
            return redirect()->route('employer.lowongan.edit', $l)->with('af2', true);
        }
        if ($publikasi) {
            return redirect()->route('employer.lowongan.index', ['tab' => 'menunggu_moderasi'])
                ->with('sukses', 'Lowongan dikirim untuk moderasi Admin. Lowongan tampil kepada mahasiswa setelah disetujui.');
        }
        return redirect()->route('employer.lowongan.index', ['tab' => 'draft'])->with('sukses', 'Draft tersimpan.');
    }
}
