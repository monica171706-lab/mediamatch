@extends('layouts.app')

@section('content')

<div class="container">

<h3>Tambah User</h3>

<form action="{{ route('users.store') }}" method="POST">

@csrf

<div class="mb-3">
<label>Nama</label>
<input type="text" name="name" class="form-control">
</div>

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control">
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control">
</div>

<div class="mb-3">
<label>Role</label>

<select name="role" class="form-control">
    <option value="admin">Admin</option>
    <option value="user">User</option>
</select>

</div>

<button class="btn btn-success">
    Simpan
</button>

<a href="{{ route('users.index') }}" class="btn btn-secondary">
    Kembali
</a>

</form>

</div>

@endsection