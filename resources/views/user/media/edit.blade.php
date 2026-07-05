@extends('layouts.app')

@section('content')

<div class="container">

    <h3>Edit Media</h3>

    <form action="{{ route('admin.media.update', $media->id) }}" method="POST" enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Judul Media</label>
            <input type="text" name="judul" class="form-control" value="{{ $media->judul }}">
        </div>

        <div class="mb-3">
            <label>Kategori</label>
            <select name="category_id" class="form-control">

                @foreach($categories as $category)

                <option value="{{ $category->id }}"
                    {{ $media->category_id == $category->id ? 'selected' : '' }}>

                    {{ $category->nama_kategori }}

                </option>

                @endforeach

            </select>
        </div>

        <div class="mb-3">
            <label>Distributor</label>
            <select name="distributor_id" class="form-control">

                @foreach($distributors as $distributor)

                <option value="{{ $distributor->id }}"
                    {{ $media->distributor_id == $distributor->id ? 'selected' : '' }}>

                    {{ $distributor->nama_distributor }}

                </option>

                @endforeach

            </select>
        </div>

        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="5">{{ $media->deskripsi }}</textarea>
        </div>

        <div class="mb-3">
            <label>Gambar Lama</label><br>

            @if($media->gambar)
                <img src="{{ asset('storage/'.$media->gambar) }}" width="150" class="img-thumbnail">
            @else
                <p>Tidak ada gambar.</p>
            @endif
        </div>

        <div class="mb-3">
            <label>Ganti Gambar</label>
            <input type="file" name="gambar" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">
            Update
        </button>

        <a href="{{ route('admin.media.index') }}" class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

@endsection