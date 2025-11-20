@extends('templates.app')

@section('content')
    <div class="container mt-5">
        <h5 class="mb-4">Detail Film</h5>

        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 text-center">
                        <img src="{{ asset('storage/' . $movie->poster) }}" alt="{{ $movie->title }}" class="img-fluid rounded shadow" style="max-width: 300px;">
                    </div>
                    <div class="col-md-8">
                        <h4 class="card-title">{{ $movie->title }}</h4>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item"><strong>Durasi:</strong> {{ $movie->duration }} menit</li>
                            <li class="list-group-item"><strong>Genre:</strong> {{ $movie->genre }}</li>
                            <li class="list-group-item"><strong>Sutradara:</strong> {{ $movie->director }}</li>
                            <li class="list-group-item"><strong>Usia Minimal:</strong> <span class="badge bg-danger">{{ $movie->age_rating }}+</span></li>
                            <li class="list-group-item"><strong>Status:</strong>
                                @if($movie->actived)
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-danger">Non-Aktif</span>
                                @endif
                            </li>
                        </ul>
                        <h6 class="mt-3">Sinopsis:</h6>
                        <p>{{ $movie->description }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-3">
            <a href="{{ route('admin.movies.index') }}" class="btn btn-secondary">Kembali</a>
            <a href="{{ route('admin.movies.edit', $movie->id) }}" class="btn btn-primary">Edit</a>
        </div>
    </div>
@endsection
