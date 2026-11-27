@extends('layouts.app')
@section('title', 'Data Master Jabatan')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <a href="{{ url('/jabatan/tambah') }}" class="btn btn-primary mb-3">+ Tambah Jabatan</a>
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Jabatan</th>
                    <th>Gaji Pokok</th>
                    <th>Tunjangan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($jabatans as $index => $jabatan)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $jabatan->nama_jabatan }}</td>
                    <td>Rp {{ number_format($jabatan->gaji_pokok, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($jabatan->tunjangan, 0, ',', '.') }}</td>
                    <td>
                        <a href="{{ url('/jabatan/edit/'.$jabatan->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <a href="{{ url('/jabatan/hapus/'.$jabatan->id) }}" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection