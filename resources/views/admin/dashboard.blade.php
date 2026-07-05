@extends('layouts.app')

@section('content')

<style>
    .judul-dashboard {
        color: var(--teks-putih) !important;
        font-weight: 700;
    }

    .kartu-neumorph {
        background: var(--bg-kartu) !important;
        border: 1px solid var(--garis-batas) !important;
        border-radius: 16px !important;
        box-shadow: 0 4px 20px rgba(0,0,0,0.2) !important;
        transition: all 0.3s ease;
    }
    .kartu-neumorph:hover {
        transform: translateY(-3px);
        border-color: var(--biru-terang);
    }

    .angka-besar {
        color: var(--biru-terang) !important;
        font-weight: 800;
        font-size: 36px;
    }

    .label-kartu {
        color: var(--teks-samar) !important;
        font-weight: 500;
        font-size: 16px;
    }
</style>

<h2 class="mb-5 judul-dashboard">📊 Dashboard Admin</h2>

<div class="row g-4">

    <div class="col-md-3 col-sm-6">
        <div class="card kartu-neumorph h-100">
            <div class="card-body text-center p-4">
                <h5 class="label-kartu mb-2">Total Pengguna</h5>
                <h2 class="angka-besar">{{ \App\Models\User::count() }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="card kartu-neumorph h-100">
            <div class="card-body text-center p-4">
                <h5 class="label-kartu mb-2">Total Media</h5>
                <h2 class="angka-besar">{{ \App\Models\Media::count() }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="card kartu-neumorph h-100">
            <div class="card-body text-center p-4">
                <h5 class="label-kartu mb-2">Total Kategori</h5>
                <h2 class="angka-besar">{{ \App\Models\Category::count() }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="card kartu-neumorph h-100">
            <div class="card-body text-center p-4">
                <h5 class="label-kartu mb-2">Total Distributor</h5>
                <h2 class="angka-besar">{{ \App\Models\Distributor::count() }}</h2>
            </div>
        </div>
    </div>

</div>

<div class="row mt-5 g-4">
    <div class="col-md-3">
        <a href="{{ route('admin.category.index') }}" class="btn kartu-neumorph w-100 py-3 text-decoration-none">
            <i class="bi bi-folder-fill me-2" style="color: var(--biru-terang);"></i> Kelola Kategori
        </a>
    </div>
    <div class="col-md-3">
        <a href="{{ route('admin.distributor.index') }}" class="btn kartu-neumorph w-100 py-3 text-decoration-none">
            <i class="bi bi-truck me-2" style="color: var(--biru-terang);"></i> Kelola Distributor
        </a>
    </div>
    <div class="col-md-3">
        <a href="{{ route('admin.media.index') }}" class="btn kartu-neumorph w-100 py-3 text-decoration-none">
            <i class="bi bi-film me-2" style="color: var(--biru-terang);"></i> Kelola Media
        </a>
    </div>
    <div class="col-md-3">
        <a href="{{ route('admin.users.index') }}" class="btn kartu-neumorph w-100 py-3 text-decoration-none">
            <i class="bi bi-people-fill me-2" style="color: var(--biru-terang);"></i> Kelola Pengguna
        </a>
    </div>
</div>

@endsection