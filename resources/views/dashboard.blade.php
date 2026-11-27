@extends('layouts.app')
@section('title', 'Dashboard Utama')

@section('content')
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <h5>Selamat datang di Sistem Informasi Penggajian!</h5>
        <p class="text-muted m-0">Silakan klik tombol "Proses Gaji" pada tabel di bawah untuk menghitung gaji karyawan dan mencatat riwayatnya ke dalam sistem.</p>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle m-0">
                <thead class="table-dark">
                    <tr>
                        <th>NIP</th>
                        <th>Nama Karyawan</th>
                        <th>Jabatan</th>
                        <th>Gaji Pokok</th>
                        <th>Tunjangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pegawais as $pegawai)
                        @php
                            $gajiPokok = $pegawai->jabatan->gaji_pokok ?? 0;
                            $tunjangan = $pegawai->jabatan->tunjangan ?? 0;
                        @endphp
                        <tr>
                            <td><span class="badge bg-secondary">{{ $pegawai->nip }}</span></td>
                            <td class="fw-semibold">{{ $pegawai->nama }}</td>
                            <td>{{ $pegawai->jabatan->nama_jabatan ?? '-' }}</td>
                            <td>Rp {{ number_format($gajiPokok, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($tunjangan, 0, ',', '.') }}</td>
                            <td>
                                <!-- Tombol Proses Gaji (Harus diklik pertama kali) -->
                                <a href="{{ url('/proses-gaji/'.$pegawai->id) }}" class="btn btn-sm btn-primary fw-bold mb-1" onclick="return confirm('Proses gaji untuk pegawai ini?')">
                                    ⚙️ Proses Gaji
                                </a>

                                <!-- Tombol Cetak Slip (Diklik setelah gaji diproses) -->
                                <a href="{{ url('/penggajian/cetak/'.$pegawai->id) }}" target="_blank" class="btn btn-sm btn-success fw-bold mb-1">
                                    🖨️ Cetak Slip PDF
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Belum ada data pegawai. Silakan tambah data di menu Karyawan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection