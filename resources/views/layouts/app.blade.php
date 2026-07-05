<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediaMatch</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.0.8/js/dataTables.js"></script>

    <style>
        /* === WARNA UTAMA === */
        :root {
            --bg-utama: #0F172A;
            --bg-sidebar: #1E293B;
            --bg-kartu: #1E293B;
            --biru-terang: #3B82F6;
            --biru-lembut: #60A5FA;
            --teks-putih: #F8FAFC;
            --teks-samar: #94A3B8;
            --garis-batas: #334155;
            --merah-lembut: rgba(239, 68, 68, 0.1);
            --merah-tegas: #EF4444;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Roboto, sans-serif;
        }

        body {
            background: var(--bg-utama) !important;
            color: var(--teks-putih) !important;
            min-height: 100vh;
        }

        /* === SIDEBAR === */
        .sidebar {
            width: 250px;
            position: fixed;
            height: 100vh;
            background: var(--bg-sidebar) !important;
            padding: 30px 20px;
            border-right: 1px solid var(--garis-batas);
        }

        .sidebar .logo {
            color: var(--biru-terang) !important;
            font-weight: 800;
            font-size: 24px;
            margin-bottom: 40px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--teks-samar) !important;
            text-decoration: none;
            padding: 12px 16px;
            margin-bottom: 8px;
            border-radius: 12px;
            transition: all 0.2s ease;
            font-weight: 500;
        }

        .sidebar a:hover {
            background: rgba(59, 130, 246, 0.1) !important;
            color: var(--teks-putih) !important;
        }

        .sidebar a.aktif {
            background: var(--biru-terang) !important;
            color: var(--teks-putih) !important;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }

        /* === KONTEN === */
        .content {
            margin-left: 270px;
            padding: 30px;
            min-height: 100vh;
        }

        .content h4, .content h2, .content h3 {
            color: var(--teks-putih) !important;
            font-weight: 700;
        }

        /* === KOMPONEN UMUM === */
        .card {
            border: 1px solid var(--garis-batas) !important;
            border-radius: 16px !important;
            background: var(--bg-kartu) !important;
            box-shadow: 0 4px 20px rgba(0,0,0,0.2) !important;
        }

        .form-control, .form-select {
            background: var(--bg-utama) !important;
            border: 1px solid var(--garis-batas) !important;
            color: var(--teks-putih) !important;
            border-radius: 10px;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--biru-terang) !important;
            box-shadow: 0 0 0 0.25rem rgba(59, 130, 246, 0.25);
        }

        .btn-primary {
            background: var(--biru-terang) !important;
            border: none !important;
            border-radius: 10px !important;
        }
        .btn-primary:hover {
            background: var(--biru-lembut) !important;
        }

        .btn-logout {
            background: var(--merah-lembut) !important;
            border: 1px solid var(--merah-tegas) !important;
            border-radius: 12px !important;
            color: var(--merah-tegas) !important;
        }
        .btn-logout:hover {
            background: var(--merah-tegas) !important;
            color: var(--teks-putih) !important;
        }

        /* === PERBAIKAN PENUH TABEL & DATA TABLE === */
        .table {
            color: var(--teks-putih) !important;
            background: transparent !important;
        }
        .table thead th {
            background: rgba(59, 130, 246, 0.2) !important;
            color: var(--teks-putih) !important;
            border-bottom: 1px solid var(--garis-batas) !important;
            font-weight: 600;
        }
        .table td {
            border-bottom: 1px solid var(--garis-batas) !important;
            color: var(--teks-putih) !important;
            background: transparent !important;
        }

        /* PAKAI !important DI SEMUA AGAR TIDAK ADA YANG MENIMPA */
        .dataTables_wrapper,
        .dataTables_wrapper * {
            color: var(--teks-putih) !important;
            border-color: var(--garis-batas) !important;
            background: transparent !important;
        }

        .dataTables_wrapper .dataTables_length select,
        .dataTables_wrapper .dataTables_filter input {
            background: var(--bg-utama) !important;
            border: 1px solid var(--garis-batas) !important;
            color: var(--teks-putih) !important;
            border-radius: 8px;
            padding: 6px 10px;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            background: var(--bg-kartu) !important;
            border: 1px solid var(--garis-batas) !important;
            color: var(--teks-putih) !important;
            border-radius: 8px;
            margin: 0 4px;
            padding: 8px 14px;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: var(--biru-terang) !important;
            border-color: var(--biru-terang) !important;
            color: var(--teks-putih) !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: var(--biru-lembut) !important;
            color: var(--teks-putih) !important;
        }
    </style>
</head>
<body>

<!-- NOTIFIKASI -->
@if(session('success'))
<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil',
    text: '{{ session('success') }}',
    timer: 2000,
    showConfirmButton: false,
    background: var(--bg-kartu),
    color: var(--teks-putih),
    iconColor: '#10B981'
});
</script>
@endif

@if(session('error'))
<script>
Swal.fire({
    icon: 'error',
    title: 'Gagal',
    text: '{{ session('error') }}',
    timer: 2500,
    showConfirmButton: false,
    background: var(--bg-kartu),
    color: var(--teks-putih),
    iconColor: var(--merah-tegas)
});
</script>
@endif

<!-- SIDEBAR -->
<div class="sidebar">
    <h2 class="logo">
        <i class="bi bi-play-circle-fill"></i> MediaMatch
    </h2>

    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'aktif' : '' }}">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    <a href="{{ route('admin.category.index') }}" class="{{ request()->routeIs('admin.category.*') ? 'aktif' : '' }}">
        <i class="bi bi-folder-fill"></i> Kategori
    </a>

    <a href="{{ route('admin.distributor.index') }}" class="{{ request()->routeIs('admin.distributor.*') ? 'aktif' : '' }}">
        <i class="bi bi-truck"></i> Distributor
    </a>

    <a href="{{ route('admin.media.index') }}" class="{{ request()->routeIs('admin.media.*') ? 'aktif' : '' }}">
        <i class="bi bi-film"></i> Media
    </a>

    <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'aktif' : '' }}">
        <i class="bi bi-people-fill"></i> Pengguna
    </a>

    <form action="{{ route('logout') }}" method="POST" class="mt-4">
        @csrf
        <button type="submit" class="btn btn-logout w-100 py-2">
            <i class="bi bi-box-arrow-right me-2"></i> Keluar
        </button>
    </form>
</div>

<!-- KONTEN -->
<div class="content">
    <div class="mb-4">
        <h4 class="fw-bold">@yield('title', 'Dashboard MediaMatch')</h4>
    </div>
    @yield('content')
</div>

@yield('script-tambahan')
</body>
</html>