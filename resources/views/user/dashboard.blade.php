@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <h2 class="mb-4 text-white">
        Selamat Datang, {{ Auth::user()->name }}
    </h2>

    {{-- ✅ KOTAK STATISTIK: WARNA TERANG & JELAS --}}
    <div class="row g-4 mb-5">

        <div class="col-md-3">
            <div class="card shadow" style="background: rgba(255,255,255,0.18); border: 1px solid rgba(255,255,255,0.3); border-radius: 12px;">
                <div class="card-body text-center py-4">
                    <h5 class="text-white-75 mb-2">Total Media</h5>
                    <h2 class="text-white fw-bold fs-1">{{ \App\Models\Media::count() }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow" style="background: rgba(255,255,255,0.18); border: 1px solid rgba(255,255,255,0.3); border-radius: 12px;">
                <div class="card-body text-center py-4">
                    <h5 class="text-white-75 mb-2">Total Kategori</h5>
                    <h2 class="text-white fw-bold fs-1">{{ \App\Models\Category::count() }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow" style="background: rgba(255,255,255,0.18); border: 1px solid rgba(255,255,255,0.3); border-radius: 12px;">
                <div class="card-body text-center py-4">
                    <h5 class="text-white-75 mb-2">Total Distributor</h5>
                    <h2 class="text-white fw-bold fs-1">{{ \App\Models\Distributor::count() }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow" style="background: rgba(255,255,255,0.18); border: 1px solid rgba(255,255,255,0.3); border-radius: 12px;">
                <div class="card-body text-center py-4">
                    <h5 class="text-white-75 mb-2">Total Pengguna</h5>
                    <h2 class="text-white fw-bold fs-1">{{ \App\Models\User::count() }}</h2>
                </div>
            </div>
        </div>

    </div>

    {{-- ✅ TABEL DAFTAR MEDIA LENGKAP --}}
    <div class="card shadow" style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2);">
        <div class="card-header" style="background: rgba(59, 130, 246, 0.3); border-bottom: 1px solid rgba(255,255,255,0.2);">
            <h5 class="text-white mb-0">Daftar Media</h5>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr style="background: rgba(59, 130, 246, 0.2); color: white;">
                        <th width="5%">No</th>
                        <th width="12%">Gambar</th>
                        <th>Judul</th>
                        <th width="15%">Kategori</th>
                        <th width="18%">Distributor</th>
                        <th width="20%">Deskripsi</th>
                        <th width="12%">Aksi</th>
                    </tr>
                </thead>
                <tbody style="color: white;">
                    @foreach(\App\Models\Media::with('category','distributor')->get() as $item)
                    <tr style="border-color: rgba(255,255,255,0.15);">
                        <td>{{ $loop->iteration }}</td>
                        
                        {{-- GAMBAR --}}
                        <td>
                            @if($item->gambar)
                                <img src="{{ asset('storage/' . $item->gambar) }}" 
                                     alt="{{ $item->judul }}" 
                                     class="img-thumbnail" 
                                     style="max-width: 80px; max-height: 60px; object-fit: cover; background: rgba(255,255,255,0.9);">
                            @else
                                <span class="text-white-50 small">Tidak ada</span>
                            @endif
                        </td>
                        
                        <td>{{ $item->judul }}</td>
                        <td>{{ $item->category->nama_kategori ?? '-' }}</td>
                        <td>{{ $item->distributor->nama_distributor ?? '-' }}</td>
                        <td>{{ Str::limit($item->deskripsi, 70) }}</td>
                        
                        {{-- ✅ TOMBOL AKSI: WARNA CERAH & JELAS --}}
                        <td>
                            <a href="{{ route('user.media.detail', $item->id) }}" 
                               class="btn btn-sm w-100" 
                               style="background: #2563eb; color: white; border: none; border-radius: 6px; font-weight: 500;">
                                Lihat Detail
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection