@extends('layouts.app')

@section('content')

<div class="container mt-4">

<h3>Tambah Media</h3>

<form action="{{ route('admin.media.store') }}"
method="POST"
enctype="multipart/form-data">

@csrf

<div class="mb-3">

<label>Judul Media</label>

<input type="text"
name="judul"
class="form-control">

</div>

<div class="mb-3">

<label>Kategori</label>

<select
name="category_id"
class="form-control">

@foreach($categories as $category)

<option value="{{ $category->id }}">

{{ $category->nama_kategori }}

</option>

@endforeach

</select>

</div>

<div class="mb-3">

<label>Distributor</label>

<select
name="distributor_id"
class="form-control">

@foreach($distributors as $distributor)

<option value="{{ $distributor->id }}">

{{ $distributor->nama_distributor }}

</option>

@endforeach

</select>

</div>

<div class="mb-3">

<label>Deskripsi</label>

<textarea
name="deskripsi"
class="form-control">

</textarea>

</div>

<div class="mb-3">

<label>Gambar</label>

<input
type="file"
name="gambar"
class="form-control">

</div>

<button class="btn btn-success">

Simpan

</button>

</form>

</div>

@endsection