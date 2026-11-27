<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Pegawai;
use App\Models\Penggajian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PenggajianController extends Controller
{
    /**
     * Menampilkan Dashboard Penggajian Karyawan
     */
    public function index()
    {
        $pegawais = Pegawai::with(['jabatan', 'penggajians'])->get();
        return view('dashboard', compact('pegawais'));
    }

    /**
     * Menampilkan Riwayat Proses Gaji
     */
    public function riwayat()
    {
        $penggajians = Penggajian::with('pegawai')->latest()->get();
        return view('penggajian.index', compact('penggajians'));
    }

    /**
     * Algoritma Perhitungan Gaji & Profiling Program
     */
    public function hitungGaji($id)
    {
        // 1. Cari data pegawai beserta jabatannya
        $pegawai = \App\Models\Pegawai::with('jabatan')->findOrFail($id);

        // 2. Lakukan perhitungan gaji
        $gajiPokok = $pegawai->jabatan->gaji_pokok;
        $tunjangan = $pegawai->jabatan->tunjangan;
        $pendapatanKotor = $gajiPokok + $tunjangan;
        $potongan = $pendapatanKotor * 0.05; // Potongan 5%
        $gajiBersih = $pendapatanKotor - $potongan;

        // 3. Simpan data tersebut ke tabel penggajians
        \App\Models\Penggajian::create([
            'pegawai_id' => $pegawai->id,
            'tanggal_gaji' => now(), // Menyimpan tanggal hari ini otomatis
            'total_gaji' => $gajiBersih,
            'status_pembayaran' => 'Lunas'
        ]);

        // 4. Kembalikan ke halaman sebelumnya dengan pesan sukses
        return back()->with('success', 'Gaji atas nama ' . $pegawai->nama . ' berhasil diproses dan disimpan! Slip PDF kini bisa dicetak.');
    }
    public function cetakSlip($id)
    {
        // 1. Cari riwayat gaji TERAKHIR berdasarkan ID PEGAWAI (bukan ID Gaji)
        $penggajian = \App\Models\Penggajian::with(['pegawai.jabatan'])
                        ->where('pegawai_id', $id)
                        ->latest()
                        ->first();

        // 2. Jika pegawai belum pernah diproses gajinya, cegah error 404 bawaan 
        // dan berikan pesan yang jelas
        if (!$penggajian) {
            return abort(404, 'GAGAL: Slip gaji belum ada! Silakan klik tombol "Proses & Simpan Gaji" terlebih dahulu untuk pegawai ini.');
        }

        // 3. Hitung kembali rinciannya
        $gajiPokok = $penggajian->pegawai->jabatan->gaji_pokok;
        $tunjangan = $penggajian->pegawai->jabatan->tunjangan;
        $kotor = $gajiPokok + $tunjangan;
        $potongan = $kotor * 0.05; // Potongan 5%
        $gajiBersih = $kotor - $potongan;

        // 4. Load file view HTML untuk dijadikan PDF
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('penggajian.slip', compact(
            'penggajian', 'gajiPokok', 'tunjangan', 'kotor', 'potongan', 'gajiBersih'
        ));

        // 5. Tampilkan PDF
        return $pdf->stream('Slip-Gaji-' . $penggajian->pegawai->nama . '.pdf');
    }

    public function destroy($id)
    {
        $penggajian = \App\Models\Penggajian::findOrFail($id);
        $penggajian->delete();

        return back()->with('success', 'Satu data riwayat gaji berhasil dihapus!');
    }
       
}