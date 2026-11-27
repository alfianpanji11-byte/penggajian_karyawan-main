@extends('layouts.app')
@section('title', 'Riwayat Proses Penggajian')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID Transaksi</th>
                    <th>Tanggal Transaksi</th>
                    <th>Nama Pegawai</th>
                    <th>Total Gaji Diterima</th>
                    <th>Status</th>
                    <!-- 1. Tambahkan Header Baru untuk Aksi -->
                    <th>Aksi</th> 
                </tr>
            </thead>
            <tbody>
                @forelse($penggajians as $gaji)
                <tr>
                    <td>#TRX-{{ str_pad($gaji->id, 4, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ \Carbon\Carbon::parse($gaji->tanggal_gaji)->format('d M Y') }}</td>
                    <td class="fw-bold">{{ $gaji->pegawai->nama ?? 'Pegawai Terhapus' }}</td>
                    <td class="text-success fw-bold">Rp {{ number_format($gaji->total_gaji, 0, ',', '.') }}</td>
                    <td><span class="badge bg-success">{{ $gaji->status_pembayaran }}</span></td>
                    
                    <!-- 2. Tambahkan tombol Hapus di dalam kolom baru -->
                    <td>
                        <a href="{{ url('/penggajian/hapus/'.$gaji->id) }}" class="btn btn-sm btn-danger fw-bold mb-1" onclick="return confirm('Yakin ingin menghapus riwayat gaji ini?')">
                            🗑️ Hapus
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <!-- 3. Ubah colspan dari 5 menjadi 6 karena ada tambahan 1 kolom -->
                    <td colspan="6" class="text-center text-muted">Belum ada riwayat penggajian.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection