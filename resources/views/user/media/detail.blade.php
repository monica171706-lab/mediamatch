@extends('layouts.app')

@section('title', 'Detail: ' . $media->judul)

@section('content')
<div class="container-fluid">
    <a href="{{ route('user.dashboard') }}" class="btn btn-secondary mb-3">
        <i class="bi bi-arrow-left"></i> Kembali ke Daftar
    </a>

    <div class="card shadow" style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2);">
        <div class="card-header" style="background: rgba(59, 130, 246, 0.3);">
            <h3 class="text-white mb-0">{{ $media->judul }}</h3>
        </div>
        <div class="card-body text-white">
            <div class="row">
                <div class="col-md-5">
                    @if($media->gambar)
                        <img src="{{ asset('storage/' . $media->gambar) }}" 
                             alt="{{ $media->judul }}" 
                             class="img-fluid rounded shadow">
                    @else
                        <div class="text-center p-5 bg-light rounded text-dark">
                            <p>Tidak ada gambar untuk media ini</p>
                        </div>
                    @endif
                </div>
                <div class="col-md-7">
                    <table class="table table-borderless text-white">
                        <tr>
                            <th width="30%">Kategori</th>
                            <td>: {{ $media->category->nama_kategori ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Distributor</th>
                            <td>: {{ $media->distributor->nama_distributor ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Deskripsi Lengkap</th>
                            <td>: {{ $media->deskripsi }}</td>
                        </tr>
                        <tr>
                            <th>Diupload Pada</th>
                            <td>: {{ $media->created_at->format('d F Y') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection