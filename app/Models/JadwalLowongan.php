<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalLowongan extends Model
{
    protected $table = 'jadwal_lowongan';
    public $timestamps = false;
    protected $fillable = ['lowongan_id', 'hari', 'slot'];
}
