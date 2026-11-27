<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    public function index()
    {
        // Menggunakan Eager Loading untuk efisiensi query (Profiling Program)
        $pegawais = Pegawai::with('jabatan')->get();
        return view('pegawai.index', compact('pegawais'));
    }

    public function create()
    {
        // Mengambil data jabatan untuk pilihan dropdown
        $jabatans = \App\Models\Jabatan::all();
        return view('pegawai.create', compact('jabatans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nip' => 'required|unique:pegawais,nip',
            'nama' => 'required|string',
            'email' => 'required|email|unique:pegawais,email',
            'jabatan_id' => 'required|exists:jabatans,id',
        ]);

        \App\Models\Pegawai::create([
            'nip' => $request->nip,
            'nama' => $request->nama,
            'email' => $request->email,
            'jabatan_id' => $request->jabatan_id,
        ]);

        return redirect('/pegawai')->with('success', 'Karyawan baru berhasil ditambahkan.');
    }
    public function edit($id)
    {
        $pegawai = \App\Models\Pegawai::findOrFail($id);
        $jabatans = \App\Models\Jabatan::all(); // Untuk pilihan dropdown
        return view('pegawai.edit', compact('pegawai', 'jabatans'));
    }

    public function update(Request $request, $id)
    {
        // Validasi dengan pengecualian ID saat ini agar nip/email tidak bentrok
        $request->validate([
            'nip' => 'required|unique:pegawais,nip,'.$id,
            'nama' => 'required|string',
            'email' => 'required|email|unique:pegawais,email,'.$id,
            'jabatan_id' => 'required|exists:jabatans,id',
        ]);

        $pegawai = \App\Models\Pegawai::findOrFail($id);
        $pegawai->update([
            'nip' => $request->nip,
            'nama' => $request->nama,
            'email' => $request->email,
            'jabatan_id' => $request->jabatan_id,
        ]);

        return redirect('/pegawai')->with('success', 'Data karyawan berhasil diperbarui!');
    }
    public function destroy($id)
    {
        $pegawai = \App\Models\Pegawai::findOrFail($id);
        $pegawai->delete();

        return redirect('/pegawai')->with('success', 'Data karyawan berhasil dihapus!');
    }
}
