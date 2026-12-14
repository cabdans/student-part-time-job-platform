<?php

namespace App\Http\Controllers\Api\Employer;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Employer\LowonganController as WebLowongan;
use App\Http\Resources\LowonganResource;
use App\Models\JadwalLowongan;
use App\Models\Lowongan;
use App\Support\Jadwal;
use App\Support\Status;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

/**
 * Kelola Lowongan milik Employer via API (padanan EMP-04 & EMP-05 di web).
 * Aturan bisnis sama: BR-09 (field wajib saat publikasi), BR-10/AF2 (belum terverifikasi → tersimpan draft).
 */
class LowonganController extends Controller
{
    /** GET /api/employer/lowongan?status=draft|menunggu_moderasi|publik|ditolak|ditutup */
    public function index(Request $request)
    {
        $this->cekAkses($request);
        $status = $request->input('status');

        $lowongan = $request->user()->employer->lowongan()
            ->with('jadwal')->withCount('lamaran')
            ->when(in_array($status, ['draft', 'menunggu_moderasi', 'publik', 'ditolak', 'ditutup'], true), fn ($q) => $q->where('status', $status))
            ->latest('updated_at')->get();

        return LowonganResource::collection($lowongan);
    }

    /** GET /api/employer/lowongan/{id} */
    public function show(Request $request, Lowongan $lowongan)
    {
        $this->cekAkses($request);
        $this->milikSaya($request, $lowongan);
        return new LowonganResource($lowongan->load('jadwal')->loadCount('lamaran'));
    }

    /** POST /api/employer/lowongan — body "aksi": "draft" (default) atau "publikasi". */
    public function store(Request $request)
    {
        $this->cekAkses($request, tulis: true);
        return $this->simpan($request, new Lowongan());
    }

    /** PUT /api/employer/lowongan/{id} — ganti seluruh isi lowongan (lowongan yang sudah ditutup tidak bisa diubah). */
    public function update(Request $request, Lowongan $lowongan)
    {
        $this->cekAkses($request, tulis: true);
        $this->milikSaya($request, $lowongan);
        abort_if($lowongan->status === 'ditutup', 409, 'Lowongan yang sudah ditutup tidak dapat diubah.');
        return $this->simpan($request, $lowongan);
    }

    /** PATCH /api/employer/lowongan/{id} — ubah sebagian: saat ini untuk menutup lowongan, body {"status": "ditutup"}. */
    public function patch(Request $request, Lowongan $lowongan)
    {
        $this->cekAkses($request);
        $this->milikSaya($request, $lowongan);
        $request->validate(['status' => ['required', Rule::in(['ditutup'])]],
            ['status.in' => 'Status hanya bisa diubah menjadi "ditutup".']);

        if ($lowongan->status !== 'publik') {
            return response()->json(['message' => 'Hanya lowongan berstatus publik yang bisa ditutup.'], 409);
        }
        $lowongan->status = 'ditutup';
        $lowongan->save();

        return (new LowonganResource($lowongan->load('jadwal')))->additional(['message' => 'Lowongan ditutup.']);
    }

    /** DELETE /api/employer/lowongan/{id} — hanya draft yang boleh dihapus. */
    public function destroy(Request $request, Lowongan $lowongan)
    {
        $this->cekAkses($request);
        $this->milikSaya($request, $lowongan);
        if ($lowongan->status !== 'draft') {
            return response()->json(['message' => 'Hanya lowongan berstatus draft yang dapat dihapus. Lowongan publik cukup ditutup (PATCH).'], 409);
        }
        $lowongan->delete();
        return response()->json(['message' => 'Draft lowongan dihapus.']);
    }

    /** Padanan middleware AksesEmployer di web. */
    private function cekAkses(Request $request, bool $tulis = false): void
    {
        $user = $request->user();
        abort_unless($user->verifikasi()->exists(), 403, 'Kirim dokumen verifikasi akun lewat website terlebih dahulu.');
        abort_if($tulis && $user->status_akun === 'ditolak', 403, 'Verifikasi akun ditolak. Ajukan ulang lewat website.');
    }

    private function milikSaya(Request $request, Lowongan $lowongan): void
    {
        abort_unless($lowongan->employer_id === $request->user()->employer->id, 403, 'Anda tidak memiliki akses ke lowongan ini.');
    }

    /** Validasi & simpan — aturan disamakan dengan Employer\LowonganController (web). */
    private function simpan(Request $request, Lowongan $l)
    {
        $user = $request->user();
        $baru = ! $l->exists;
        $publikasi = $request->input('aksi') === 'publikasi';
        $besok = today()->addDay()->toDateString();
        $maks = today()->addDays(60)->toDateString();
        $wajib = $publikasi ? 'required' : 'nullable';

        $aturan = [
            'aksi' => ['nullable', Rule::in(['draft', 'publikasi'])],
            'posisi' => [$wajib, 'string', 'min:5', 'max:80'],
            'job_desk' => [$wajib, 'string', 'min:50', 'max:2000'],
            'jenis_kerja' => [$wajib, Rule::in(array_keys(Status::JENIS_KERJA))],
            'sistem_kerja' => [$wajib, Rule::in(array_keys(Status::SISTEM_KERJA))],
            'kota' => [$wajib, Rule::in(Status::KOTA)],
            'alamat_kerja' => [$publikasi ? 'required_unless:sistem_kerja,remote' : 'nullable', 'nullable', 'string', 'min:5', 'max:150'],
            'jadwal_fleksibel' => ['nullable', 'boolean'],
            'jadwal' => ['nullable', 'array'],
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
            'gaji_maks.gte' => 'Gaji maksimum tidak boleh lebih kecil dari gaji minimum.',
            'gaji_min.min' => 'Gaji harus angka Rupiah yang wajar (minimal Rp1.000).',
            'batas_lamaran.after_or_equal' => 'Batas lamaran paling cepat besok.',
            'batas_lamaran.before_or_equal' => 'Batas lamaran paling lambat 60 hari dari hari ini.',
            'beban_kerja_jam_minggu.between' => 'Beban kerja harus antara 1 dan 40 jam/minggu.',
            'jadwal.*.in' => 'Slot jadwal tidak valid. Format: "hari-slot", mis. "senin-sore".',
        ];

        $v = Validator::make($request->all(), $aturan, $pesan, WebLowongan::LABEL);
        $v->after(function ($v) use ($request, $publikasi) {
            $flex = $request->boolean('jadwal_fleksibel');
            $slot = (array) $request->input('jadwal', []);
            if ($publikasi && ! $flex && ! $slot) {
                $v->errors()->add('jadwal', 'Pilih minimal satu slot jadwal atau set jadwal_fleksibel = true.');
            }
            $jam = Jadwal::totalJam($slot);
            if (! $flex && $jam > 0 && (int) $request->input('beban_kerja_jam_minggu') > $jam) {
                $v->errors()->add('beban_kerja_jam_minggu', "Beban kerja melebihi total jam pada jadwal yang dipilih (maks. {$jam} jam/minggu).");
            }
            $n = (int) $request->input('durasi_nilai');
            $hari = match ($request->input('durasi_satuan')) { 'hari' => $n, 'minggu' => $n * 7, default => $n * 30 };
            if ($n && $hari > 183) $v->errors()->add('durasi_nilai', 'Durasi maksimal 6 bulan (proyek jangka pendek).');
        });
        $d = $v->validate(); // gagal → otomatis 422 JSON berisi daftar error per field

        $flex = $request->boolean('jadwal_fleksibel');
        $alamat = $d['alamat_kerja'] ?? null;
        $area = $alamat && str_contains($alamat, ',') ? trim(explode(',', $alamat)[1]) : null;
        $remote = ($d['sistem_kerja'] ?? null) === 'remote';

        DB::transaction(function () use ($l, $d, $flex, $alamat, $area, $remote, $user, $publikasi, $request) {
            $l->fill(collect($d)->only(['posisi', 'job_desk', 'jenis_kerja', 'sistem_kerja', 'kota', 'durasi_nilai', 'durasi_satuan',
                'beban_kerja_jam_minggu', 'gaji_min', 'gaji_maks', 'satuan_gaji', 'kriteria', 'batas_lamaran'])->all());
            $l->alamat_kerja = $remote ? null : $alamat;
            $l->area = $remote ? null : ($area && strcasecmp($area, (string) ($d['kota'] ?? '')) ? $area : null);
            $l->jadwal_fleksibel = $flex;
            $l->jenjang_diterima = ! empty($d['jenjang_diterima']) ? array_values($d['jenjang_diterima']) : null;
            $l->employer_id = $user->employer->id;
            $l->status = $publikasi && $user->terverifikasi() ? 'menunggu_moderasi' : 'draft';
            $l->alasan_penolakan = null;
            $l->save();
            $l->jadwal()->delete();
            if (! $flex) foreach (array_unique((array) $request->input('jadwal', [])) as $k) {
                [$h, $s] = explode('-', $k);
                JadwalLowongan::create(['lowongan_id' => $l->id, 'hari' => $h, 'slot' => $s]);
            }
        });

        $pesanHasil = match (true) {
            $publikasi && ! $user->terverifikasi() => 'Akun employer belum terverifikasi, lowongan disimpan sebagai draft (AF2).',
            $publikasi => 'Lowongan dikirim untuk moderasi Admin. Tampil ke mahasiswa setelah disetujui.',
            default => 'Draft tersimpan.',
        };

        return (new LowonganResource($l->fresh('jadwal')))
            ->additional(['message' => $pesanHasil])
            ->response()->setStatusCode($baru ? 201 : 200);
    }
}
