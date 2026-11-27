<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Jabatan;

class JabatanIntegrationTest extends TestCase
{
    use RefreshDatabase; // Mereset database khusus untuk keperluan testing

    /**
     * Pengujian integrasi: Memastikan alur penambahan jabatan berfungsi.
     */
    public function test_integrasi_tambah_jabatan_berhasil(): void
    {
        // 1. Simulasikan user mengirim data melalui form POST
        $response = $this->post('/jabatan/simpan', [
            'nama_jabatan' => 'Programmer',
            'gaji_pokok' => 7000000,
            'tunjangan' => 1500000,
        ]);

        // 2. Pastikan aplikasi mengarahkan (redirect) kembali ke halaman jabatan
        $response->assertRedirect('/jabatan');

        // 3. Pastikan data tersebut benar-benar masuk ke database (Integrasi SQL berhasil)
        $this->assertDatabaseHas('jabatans', [
            'nama_jabatan' => 'Programmer',
            'gaji_pokok' => 7000000,
        ]);
    }
}