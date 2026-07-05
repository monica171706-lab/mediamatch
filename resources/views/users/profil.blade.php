@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4">Profil Pengguna</h2>

    <div class="card shadow" style="max-width: 600px;">
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form action="{{ route('user.profil.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Nama Lengkap</label>
                    <input type="text" name="name" class="form-control" 
                           value="{{ old('name', Auth::user()->name) }}" required>
                </div>

                <div class="mb-3">
                    <label>Alamat Email</label>
                    <input type="email" name="email" class="form-control" 
                           value="{{ old('email', Auth::user()->email) }}" required>
                </div>

                <div class="mb-3">
                    <label>Peran Akun</label>
                    <input type="text" class="form-control bg-light" 
                           value="{{ ucfirst(Auth::user()->role) }}" readonly>
                </div>

                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>
@endsection