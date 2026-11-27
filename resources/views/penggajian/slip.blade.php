<!DOCTYPE html>
<html>
<head>
    <title>Slip Gaji</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 14px; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
        .table-info { width: 100%; margin-bottom: 20px; }
        .table-info td { padding: 5px; }
        .table-rincian { width: 100%; border-collapse: collapse; }
        .table-rincian th, .table-rincian td { border: 1px solid #000; padding: 8px; }
        .table-rincian th { background-color: #f2f2f2; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <h2>SLIP GAJI KARYAWAN</h2>
        <p>Bulan: {{ \Carbon\Carbon::parse($penggajian->tanggal_gaji)->translatedFormat('F Y') }}</p>
    </div>

    <table class="table-info">
        <tr>
            <td width="15%"><strong>NIP</strong></td>
            <td width="35%">: {{ $penggajian->pegawai->nip }}</td>
            <td width="15%"><strong>Tanggal</strong></td>
            <td width="35%">: {{ \Carbon\Carbon::parse($penggajian->tanggal_gaji)->format('d-m-Y') }}</td>
        </tr>
        <tr>
            <td><strong>Nama</strong></td>
            <td>: {{ $penggajian->pegawai->nama }}</td>
            <td><strong>Status</strong></td>
            <td>: {{ $penggajian->status_pembayaran }}</td>
        </tr>
        <tr>
            <td><strong>Jabatan</strong></td>
            <td>: {{ $penggajian->pegawai->jabatan->nama_jabatan }}</td>
            <td></td>
            <td></td>
        </tr>
    </table>

    <table class="table-rincian">
        <thead>
            <tr>
                <th>Keterangan</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Gaji Pokok</td>
                <td class="text-right">Rp {{ number_format($gajiPokok, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Tunjangan</td>
                <td class="text-right">Rp {{ number_format($tunjangan, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td><strong>Pendapatan Kotor</strong></td>
                <td class="text-right"><strong>Rp {{ number_format($kotor, 0, ',', '.') }}</strong></td>
            </tr>
            <tr>
                <td>Potongan (5%)</td>
                <td class="text-right">Rp {{ number_format($potongan, 0, ',', '.') }}</td>
            </tr>
        </tbody>
        <tfoot>
            <tr>
                <th>Total Gaji Bersih (Take Home Pay)</th>
                <th class="text-right">Rp {{ number_format($gajiBersih, 0, ',', '.') }}</th>
            </tr>
        </tfoot>
    </table>
    
    <br><br>
    <table width="100%">
        <tr>
            <td width="70%"></td>
            <td class="text-center">
                Mengetahui,<br><br><br><br>
                <strong>( HRD Manager )</strong>
            </td>
        </tr>
    </table>
</body>
</html>