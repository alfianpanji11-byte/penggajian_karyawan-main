<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penggajian extends Model
{
    use HasFactory;

    // 1. Izinkan kolom ini diisi secara otomatis oleh Controller
    protected $fillable = [
        'pegawai_id',
        'tanggal_gaji',
        'total_gaji',
        'status_pembayaran'
    ];

    // 2. Hubungkan kembali Penggajian ke tabel Pegawai
    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class);
    }
}