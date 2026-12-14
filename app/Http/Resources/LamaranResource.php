<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Bentuk JSON Lamaran untuk Employer.
 * NPM tidak pernah dikirim (UU PDP); telepon hanya tampil setelah lamaran Diterima (BR-20).
 */
class LamaranResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $m = $this->mahasiswa;
        return [
            'id' => $this->id,
            'lowongan_id' => $this->lowongan_id,
            'status' => $this->status,
            'pesan' => $this->pesan,
            'tautan_portofolio' => $this->tautan_portofolio,
            'ada_cv' => (bool) $this->cv_file,
            'catatan_employer' => $this->catatan_employer,
            'dikirim_pada' => $this->dikirim_pada?->toIso8601String(),
            'mahasiswa' => $this->whenLoaded('mahasiswa', fn () => [
                'nama' => $m->user?->name,
                'perguruan_tinggi' => $m->perguruanTinggi?->label(),
                'program_studi' => $m->program_studi,
                'jenjang' => $m->jenjang,
                'semester' => $m->semester,
                'telepon' => $this->status === 'diterima' ? $m->telepon : null,
            ]),
        ];
    }
}
