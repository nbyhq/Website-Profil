@extends('layouts.app')

@section('title', 'Blog')

@section('content')
    <div class="row">
        <div class="col-12 mb-4">
            <h1 class="display-6 fw-bold">Blog</h1>
            <hr>
        </div>
    </div>

    <div class="row g-4">
        @forelse ($artikel as $item)
            <div class="col-md-6">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">{{ $item['judul'] }}</h5>
                        <p class="card-text text-muted">
                            <small>📅 {{ $item['tanggal'] }} | ✍️ {{ $item['penulis'] }}</small>
                        </p>
                        <a href="#" class="btn btn-sm btn-danger">Baca Selengkapnya</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-warning">Belum ada artikel yang ditampilkan.</div>
            </div>
        @endforelse
    </div>
@endsection
