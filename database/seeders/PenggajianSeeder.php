<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PenggajianSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Data Jabatan
        $jabatanId = DB::table('jabatans')->insertGetId([
            'nama_jabatan' => 'System Analyst',
            'gaji_pokok' => 8000000,
            'tunjangan' => 2000000,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. Data Pegawai
        DB::table('pegawais')->insert([
            'nip' => 'PEG-2026-001',
            'nama' => 'Budi Santoso',
            'jabatan_id' => $jabatanId,
            'email' => 'budi@example.com',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}