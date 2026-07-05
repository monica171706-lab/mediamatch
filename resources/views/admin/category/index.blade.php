@extends('layouts.app')
@section('title', 'Data Kategori')

@section('content')
<style>
    /* === JUDUL HALAMAN === */
    .judul-utama {
        color: var(--teks-putih) !important;
        font-weight: 700;
        font-size: 28px;
        margin-bottom: 30px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    /* === KARTU TABEL === */
    .kartu-utama {
        background: var(--bg-kartu) !important;
        border: 1px solid var(--garis-batas) !important;
        border-radius: 20px !important;
        padding: 30px;
        box-shadow: 0 8px 30px rgba(0,0,0,0.25) !important;
    }

    .judul-kartu {
        color: var(--teks-putih) !important;
        font-weight: 600;
        font-size: 18px;
        margin-bottom: 25px;
    }

    /* === TOMBOL TAMBAH === */
    .btn-tambah {
        background: var(--biru-terang) !important;
        border: none !important;
        border-radius: 12px !important;
        color: #fff !important;
        padding: 10px 20px;
        font-weight: 500;
        box-shadow: 0 4px 15px rgba(59,130,246,0.3);
        transition: all 0.2s ease;
    }
    .btn-tambah:hover {
        background: var(--biru-lembut) !important;
        transform: translateY(-2px);
    }

    /* === ATUR DATA TABLE AGAR TIDAK JELEK === */
    .dataTables_wrapper {
        color: var(--teks-samar) !important;
        font-size: 15px;
    }

    /* === TAMPILKAN PILIH JUMLAH DATA === */
    .dataTables_wrapper .dataTables_length {
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .dataTables_wrapper .dataTables_length label {
        color: var(--teks-putih) !important;
        font-weight: 500;
    }
    .dataTables_wrapper .dataTables_length select {
        background: var(--bg-utama) !important;
        border: 1px solid var(--garis-batas) !important;
        color: var(--teks-putih) !important;
        border-radius: 10px !important;
        padding: 6px 12px !important;
        outline: none !important;
        box-shadow: none !important;
    }

    /* === KOTAK PENCARIAN === */
    .dataTables_wrapper .dataTables_filter {
        margin-bottom: 20px;
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 8px;
    }
    .dataTables_wrapper .dataTables_filter label {
        color: var(--teks-putih) !important;
        font-weight: 500;
    }
    .dataTables_wrapper .dataTables_filter input {
        background: var(--bg-utama) !important;
        border: 1px solid var(--garis-batas) !important;
        color: var(--teks-putih) !important;
        border-radius: 10px !important;
        padding: 8px 14px !important;
        width: 280px;
        outline: none !important;
        box-shadow: none !important;
    }
    .dataTables_wrapper .dataTables_filter input::placeholder {
        color: var(--teks-samar) !important;
    }

    /* === TABEL === */
    #tabel-kategori {
        width: 100% !important;
        border-collapse: separate;
        border-spacing: 0;
    }
    #tabel-kategori thead th {
        background: rgba(59,130,246,0.15) !important;
        color: var(--biru-lembut) !important;
        font-weight: 600;
        padding: 16px 14px !important;
        border: none !important;
        border-bottom: 2px solid rgba(59,130,246,0.2) !important;
    }
    #tabel-kategori thead th:first-child {
        border-top-left-radius: 12px;
    }
    #tabel-kategori thead th:last-child {
        border-top-right-radius: 12px;
    }

    #tabel-kategori tbody td {
        color: var(--teks-putih) !important;
        padding: 16px 14px !important;
        border: none !important;
        border-bottom: 1px solid var(--garis-batas) !important;
        vertical-align: middle;
    }
    #tabel-kategori tbody tr:last-child td {
        border-bottom: none !important;
    }
    #tabel-kategori tbody tr:hover {
        background: rgba(59,130,246,0.05) !important;
    }

    /* === INFORMASI & TOMBOL HALAMAN === */
    .dataTables_wrapper .dataTables_info {
        margin-top: 20px;
        color: var(--teks-samar) !important;
    }
    .dataTables_wrapper .dataTables_paginate {
        margin-top: 20px;
        display: flex;
        justify-content: flex-end;
        gap: 8px;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button {
        background: var(--bg-utama) !important;
        border: 1px solid var(--garis-batas) !important;
        color: var(--teks-samar) !important;
        border-radius: 10px !important;
        padding: 8px 16px !important;
        transition: all 0.2s ease;
        cursor: pointer;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button:hover:not(.disabled) {
        background: var(--biru-lembut) !important;
        border-color: var(--biru-lembut) !important;
        color: #fff !important;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background: var(--biru-terang) !important;
        border-color: var(--biru-terang) !important;
        color: #fff !important;
        font-weight: 500;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button.disabled {
        opacity: 0.4;
        cursor: not-allowed;
    }

    /* === TOMBOL AKSI === */
    .btn-edit {
        background: #F59E0B !important;
        border: none !important;
        color: #000 !important;
        border-radius: 8px !important;
        padding: 7px 14px !important;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.2s ease;
    }
    .btn-edit:hover {
        background: #D97706 !important;
        transform: translateY(-1px);
    }
    .btn-hapus {
        background: #EF4444 !important;
        border: none !important;
        color: #fff !important;
        border-radius: 8px !important;
        padding: 7px 14px !important;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.2s ease;
    }
    .btn-hapus:hover {
        background: #DC2626 !important;
        transform: translateY(-1px);
    }
</style>

<h2 class="judul-utama">
    <i class="bi bi-folder2-open"></i> Data Kategori
</h2>

<div class="kartu-utama">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="judul-kartu">Daftar Semua Kategori</h5>
        <a href="{{ route('admin.category.create') }}" class="btn btn-tambah">
            <i class="bi bi-plus-lg me-2"></i>Tambah Kategori
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success mb-4" style="background: rgba(16,185,129,0.15); border:1px solid #10B981; color:#10B981; border-radius:12px;">
            {{ session('success') }}
        </div>
    @endif

    <table class="table" id="tabel-kategori">
        <thead>
            <tr>
                <th width="8%">No</th>
                <th width="72%">Nama Kategori</th>
                <th width="20%">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @if($categories->isNotEmpty())
                @foreach($categories as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->nama_kategori }}</td>
                    <td>
                        <a href="{{ route('admin.category.edit', $item->id) }}" class="btn btn-edit me-2">
                            <i class="bi bi-pencil-square me-1"></i>Edit
                        </a>
                        <form action="{{ route('admin.category.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus kategori ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-hapus">
                                <i class="bi bi-trash3 me-1"></i>Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="3" class="text-center py-5" style="color: var(--teks-samar);">
                        <i class="bi bi-inbox fs-1 mb-3 d-block"></i>
                        Belum ada data kategori. Silakan tambah kategori baru!
                    </td>
                </tr>
            @endif
        </tbody>
    </table>
</div>
@endsection

@section('script-tambahan')
<script>
document.addEventListener('DOMContentLoaded', function () {
    $.fn.dataTable.ext.errMode = 'none';
    new DataTable('#tabel-kategori', {
        responsive: true,
        autoWidth: false,
        ordering: false,
        pageLength: 10,
        language: {
            search: "Cari kategori:",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            paginate: {
                previous: "Sebelumnya",
                next: "Selanjutnya"
            }
        }
    });
});
</script>
@endsection