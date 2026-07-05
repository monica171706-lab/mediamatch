@extends('layouts.app')

@section('content')

<div class="container">

    <h3>Edit Kategori</h3>

    <form action="{{ route('admin.category.update',$category->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Kategori</label>
            <input type="text"
                   name="nama_kategori"
                   class="form-control"
                   value="{{ $category->nama_kategori }}"
                   required>
        </div>

        <button type="submit" class="btn btn-primary">
            Update
        </button>

        <a href="{{ route('admin.category.index') }}" class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

@endsection