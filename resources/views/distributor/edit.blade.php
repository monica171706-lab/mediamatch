@extends('layouts.app')

@section('content')

<div class="container">

    <h3>Edit Distributor</h3>

    <form action="{{ route('admin.distributor.update',$distributor->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Distributor</label>
            <input type="text"
                   name="nama_distributor"
                   class="form-control"
                   value="{{ $distributor->nama_distributor }}"
                   required>
        </div>

        <div class="mb-3">
            <label>Alamat</label>
            <textarea name="alamat"
                      class="form-control"
                      rows="4"
                      required>{{ $distributor->alamat }}</textarea>
        </div>

        <div class="mb-3">
            <label>No HP</label>
            <input type="text"
                   name="no_hp"
                   class="form-control"
                   value="{{ $distributor->no_hp }}"
                   required>
        </div>

        <button type="submit" class="btn btn-primary">
            Update
        </button>

        <a href="{{ route('admin.distributor.index') }}" class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

@endsection