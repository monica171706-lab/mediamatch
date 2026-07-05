@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <h2 class="mb-4">
        Selamat Datang, {{ Auth::user()->name }}
    </h2>

    <div class="row">

        <div class="col-md-4">

            <div class="card shadow border-0">

                <div class="card-body text-center">

                    <h5>Total Media</h5>

                    <h1>{{ \App\Models\Media::count() }}</h1>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card shadow border-0">

                <div class="card-body text-center">

                    <h5>Total Kategori</h5>

                    <h1>{{ \App\Models\Category::count() }}</h1>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card shadow border-0">

                <div class="card-body text-center">

                    <h5>Total Distributor</h5>

                    <h1>{{ \App\Models\Distributor::count() }}</h1>

                </div>

            </div>

        </div>

    </div>

    <div class="card shadow mt-4">

        <div class="card-header">

            <h5>Daftar Media</h5>

        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <thead class="table-primary">

                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Distributor</th>
                    </tr>

                </thead>

                <tbody>

                @foreach(\App\Models\Media::with('category','distributor')->get() as $media)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $media->judul }}</td>

                    <td>{{ $media->category->nama_kategori }}</td>

                    <td>{{ $media->distributor->nama_distributor }}</td>

                </tr>

                @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection