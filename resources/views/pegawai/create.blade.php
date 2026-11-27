@extends('layouts.app')
@section('title', 'Tambah Data Karyawan')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="{{ url('/pegawai/simpan') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>NIP Karyawan</label>
                <input type="text" name="nip" class="form-control" required placeholder="Contoh: PEG-001">
            </div>
            <div class="mb-3">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Pilih Jabatan</label>
                <select name="jabatan_id" class="form-control" required>
                    <option value="">-- Pilih Jabatan --</option>
                    @foreach($jabatans as $jabatan)
                        <option value="{{ $jabatan->id }}">{{ $jabatan->nama_jabatan }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Data</button>
            <a href="{{ url('/pegawai') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection