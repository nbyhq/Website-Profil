@extends('layouts.app')

@section('title', 'Portofolio')

@section('content')
    <div class="row">
        <div class="col-12 mb-4">
            <h1 class="display-6 fw-bold">Portofolio</h1>
            <hr>
        </div>
    </div>

    <div class="row g-4">
        @forelse ($proyek as $item)
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">{{ $item['judul'] }}</h5>
                        <p class="card-text text-muted">{{ $item['teknologi'] }}</p>
                        <span class="badge bg-danger">{{ $item['tahun'] }}</span>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-warning">Belum ada proyek yang ditampilkan.</div>
            </div>
        @endforelse
    </div>
@endsection
