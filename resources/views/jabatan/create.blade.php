@extends('layouts.app')
@section('title', 'Tambah Data Jabatan')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="{{ url('/jabatan/simpan') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Nama Jabatan</label>
                <input type="text" name="nama_jabatan" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Gaji Pokok</label>
                <input type="number" name="gaji_pokok" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Tunjangan</label>
                <input type="number" name="tunjangan" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Data</button>
            <a href="{{ url('/jabatan') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection