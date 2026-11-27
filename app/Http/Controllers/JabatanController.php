<?php

namespace App\Http\Controllers;

use App\Models\Jabatan;
use Illuminate\Http\Request;

class JabatanController extends Controller
{
    public function index()
    {
        $jabatans = Jabatan::all();
        return view('jabatan.index', compact('jabatans'));
    }

    /**
     * Menampilkan form tambah jabatan
     */
    public function create()
    {
        return view('jabatan.create');
    }

    /**
     * Menyimpan data jabatan ke basis data
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama_jabatan' => 'required|string|max:255',
            'gaji_pokok' => 'required|numeric',
            'tunjangan' => 'required|numeric',
        ]);

        // Menyimpan data menggunakan Eloquent (Akses basis data)
        Jabatan::create([
            'nama_jabatan' => $request->nama_jabatan,
            'gaji_pokok' => $request->gaji_pokok,
            'tunjangan' => $request->tunjangan,
        ]);

        // Mengarahkan kembali ke halaman index
        return redirect('/jabatan')->with('success', 'Data jabatan berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $jabatan = \App\Models\Jabatan::findOrFail($id);
        return view('jabatan.edit', compact('jabatan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_jabatan' => 'required|string|max:255',
            'gaji_pokok' => 'required|numeric',
            'tunjangan' => 'required|numeric',
        ]);

        $jabatan = \App\Models\Jabatan::findOrFail($id);
        $jabatan->update([
            'nama_jabatan' => $request->nama_jabatan,
            'gaji_pokok' => $request->gaji_pokok,
            'tunjangan' => $request->tunjangan,
        ]);

        return redirect('/jabatan')->with('success', 'Data jabatan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $jabatan = \App\Models\Jabatan::findOrFail($id);
        $jabatan->delete();

        return redirect('/jabatan')->with('success', 'Data jabatan berhasil dihapus!');
    }
}