<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Verifikasi extends Model
{
    protected $table = 'verifikasi';
    protected $fillable = ['user_id', 'jenis', 'periode_semester_id', 'ktm_file', 'jenis_bukti_aktif', 'bukti_aktif_file', 'dokumen_legalitas_file',
        'status', 'alasan_penolakan', 'catatan', 'diperiksa_oleh', 'diajukan_pada', 'diputuskan_pada'];

    protected function casts(): array
    {
        return ['diajukan_pada' => 'datetime', 'diputuskan_pada' => 'datetime'];
    }

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function periode(): BelongsTo { return $this->belongsTo(PeriodeSemester::class, 'periode_semester_id'); }
    public function pemeriksa(): BelongsTo { return $this->belongsTo(Admin::class, 'diperiksa_oleh'); }
}
