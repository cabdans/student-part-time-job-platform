<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** Bentuk JSON Lowongan — dipakai endpoint Employer dan Mahasiswa. */
class LowonganResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'posisi' => $this->posisi,
            'status' => $this->status,
            'jenis_kerja' => $this->jenis_kerja,
            'sistem_kerja' => $this->sistem_kerja,
            'kota' => $this->kota,
            'area' => $this->area,
            'alamat_kerja' => $this->alamat_kerja,
            'job_desk' => $this->job_desk,
            'kriteria' => $this->kriteria,
            'jadwal_fleksibel' => (bool) $this->jadwal_fleksibel,
            'jadwal' => $this->whenLoaded('jadwal', fn () => $this->slotKunci()),
            'durasi' => ['nilai' => $this->durasi_nilai, 'satuan' => $this->durasi_satuan],
            'beban_kerja_jam_minggu' => $this->beban_kerja_jam_minggu,
            'gaji' => ['min' => $this->gaji_min, 'maks' => $this->gaji_maks, 'satuan' => $this->satuan_gaji, 'label' => $this->gajiLabel()],
            'jenjang_diterima' => $this->jenjang_diterima,
            'batas_lamaran' => $this->batas_lamaran?->toDateString(),
            'alasan_penolakan' => $this->when($this->status === 'ditolak', $this->alasan_penolakan),
            'jumlah_pelamar' => $this->whenCounted('lamaran'),
            'kecocokan_jadwal' => $this->when($this->cocok !== null, $this->cocok),
            'employer' => $this->whenLoaded('employer', fn () => ['id' => $this->employer->id, 'nama' => $this->employer->nama()]),
            'dipublikasikan_pada' => $this->dipublikasikan_pada?->toIso8601String(),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
