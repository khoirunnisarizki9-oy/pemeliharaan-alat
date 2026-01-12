<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaintenanceLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_alat',
        'jenis_pemeliharaan',
        'tanggal_perawatan',
        'komponen_diperiksa',
        'tindakan_perbaikan',
        'suku_cadang_diganti',
        'pelaksana',
    ];
}
