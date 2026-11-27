@extends('layouts.app')
@section('title', 'Data Karyawan')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
      <a href="{{ url('/pegawai/tambah') }}" class="btn btn-primary mb-3">+ Tambah Karyawan</a> 
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>NIP</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Jabatan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pegawais as $pegawai)
                <tr>
                    <td><span class="badge bg-secondary">{{ $pegawai->nip }}</span></td>
                    <td class="fw-bold">{{ $pegawai->nama }}</td>
                    <td>{{ $pegawai->email }}</td>
                    <td>{{ $pegawai->jabatan->nama_jabatan ?? '-' }}</td>
                    <td>
                       <a href="{{ url('/pegawai/edit/'.$pegawai->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <a href="{{ url('/pegawai/hapus/'.$pegawai->id) }}" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection