<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Penggajian - Uji Kompetensi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .sidebar { min-height: 100vh; background-color: #2c3e50; }
        .sidebar a { color: #ecf0f1; text-decoration: none; padding: 15px; display: block; border-bottom: 1px solid #34495e; }
        .sidebar a:hover { background-color: #34495e; }
        .content { padding: 20px; }
    </style>
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar text-white p-0" style="width: 250px;">
            <h4 class="text-center py-4 m-0 border-bottom">Sistem Gaji</h4>
            <a href="{{ url('/') }}">🏠 Dashboard</a>
            <a href="{{ url('/jabatan') }}">💼 Data Jabatan</a>
            <a href="{{ url('/pegawai') }}">👥 Data Karyawan</a>
            <a href="{{ url('/penggajian') }}">💰 Proses Gaji</a>
        </div>

        <!-- Main Content -->
        <div class="content flex-grow-1 bg-light">
            <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 shadow-sm">
    <div class="container-fluid">
        <!-- Bagian Kiri: Nama Aplikasi -->
        <a class="navbar-brand fw-bold" href="{{ url('/') }}">Sistem Penggajian</a>
        
        <!-- Tombol Hamburger untuk tampilan Mobile -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarAplikasi">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Bagian Kanan: Tombol Logout -->
        <div class="collapse navbar-collapse" id="navbarAplikasi">
            <!-- Class 'ms-auto' di bawah ini yang berfungsi mendorong item ke ujung kanan -->
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <span class="text-white me-3">Halo, Administrator!</span>
                </li>
                <li class="nav-item">
                    <form action="{{ url('/logout') }}" method="POST" class="m-0 p-0">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm fw-bold px-3">
                            Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
                    <strong>Berhasil!</strong> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            <!-- Tempat Konten Berubah-ubah -->
            @yield('content')
            
            <ul class="navbar-nav ms-auto">
    <li class="nav-item">
        <form action="{{ url('/logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-danger btn-sm fw-bold">Logout</button>
        </form>
    </li>
</ul>
        </div>
    </div>
</body>
</html>