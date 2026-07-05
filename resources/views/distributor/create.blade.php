@extends('layouts.app')

@section('content')

<div class="container">

    <h3>Tambah Distributor</h3>

    <form action="{{ route('admin.distributor.store') }}" method="POST">

        @csrf

        <div class="mb-3">
            <label>Nama Distributor</label>
            <input type="text" name="nama_distributor" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control" rows="4" required></textarea>
        </div>

        <div class="mb-3">
            <label>No HP</label>
            <input type="text" name="no_hp" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">
            Simpan
        </button>

        <a href="{{ route('admin.distributor.index') }}" class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

@endsection