@extends('layouts.app')

@section('content')

<div class="container">

    <h3>Tambah Kategori</h3>

    <form action="{{ route('admin.category.store') }}" method="POST">

        @csrf

        <div class="mb-3">
            <label>Nama Kategori</label>
            <input type="text" name="nama_kategori" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">
            Simpan
        </button>

        <a href="{{ route('admin.category.index') }}" class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

@endsection