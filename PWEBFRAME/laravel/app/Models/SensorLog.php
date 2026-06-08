<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SensorLog extends Model
{
    // Hubungkan model ini ke tabel sensor_logs di database
    protected $table = 'sensor_logs';

    // Izinkan kolom-kolom ini untuk diisi data
    protected $fillable = [
        'suhu', 
        'kelembapan_tanah', 
        'status_pompa', 
        'durasi_fuzzy'
    ];
}