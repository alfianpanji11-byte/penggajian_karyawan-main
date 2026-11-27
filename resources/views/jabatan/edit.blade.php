@extends('layouts.app')
@section('title', 'Edit Data Jabatan')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="{{ url('/jabatan/update/'.$jabatan->id) }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Nama Jabatan</label>
                <input type="text" name="nama_jabatan" class="form-control" value="{{ $jabatan->nama_jabatan }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Gaji Pokok</label>
                <input type="number" name="gaji_pokok" class="form-control" value="{{ $jabatan->gaji_pokok }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Tunjangan</label>
                <input type="number" name="tunjangan" class="form-control" value="{{ $jabatan->tunjangan }}" required>
            </div>
            <button type="submit" class="btn btn-primary">Update Data</button>
            <a href="{{ url('/jabatan') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection