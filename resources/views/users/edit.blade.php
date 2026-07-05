@extends('layouts.app')

@section('content')

<div class="container">

<h3>Edit User</h3>

<form action="{{ route('users.update',$user->id) }}" method="POST">

@csrf
@method('PUT')

<div class="mb-3">
<label>Nama</label>
<input type="text" name="name" class="form-control" value="{{ $user->name }}">
</div>

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control" value="{{ $user->email }}">
</div>

<div class="mb-3">
<label>Role</label>

<select name="role" class="form-control">

    <option value="admin" {{ $user->role=='admin'?'selected':'' }}>
        Admin
    </option>

    <option value="user" {{ $user->role=='user'?'selected':'' }}>
        User
    </option>

</select>

</div>

<button class="btn btn-primary">
    Update
</button>

<a href="{{ route('users.index') }}" class="btn btn-secondary">
    Kembali
</a>

</form>

</div>

@endsection