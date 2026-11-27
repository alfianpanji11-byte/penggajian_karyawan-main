@extends('layouts.app')
@section('title', 'Edit Data Karyawan')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="{{ url('/pegawai/update/'.$pegawai->id) }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>NIP Karyawan</label>
                <input type="text" name="nip" class="form-control" value="{{ $pegawai->nip }}" required>
            </div>
            <div class="mb-3">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" value="{{ $pegawai->nama }}" required>
            </div>
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="{{ $pegawai->email }}" required>
            </div>
            <div class="mb-3">
                <label>Pilih Jabatan</label>
                <select name="jabatan_id" class="form-control" required>
                    @foreach($jabatans as $jabatan)
                        <option value="{{ $jabatan->id }}" {{ $pegawai->jabatan_id == $jabatan->id ? 'selected' : '' }}>
                            {{ $jabatan->nama_jabatan }}
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Update Data</button>
            <a href="{{ url('/pegawai') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection