@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

    <x-alert type="success" message="Selamat datang di Laravel 13!" />

    {{-- Test Breadcrumb --}}
<x-breadcrumb :links="['Beranda' => '/', 'Dashboard' => '#', 'Home' => '#']" />

{{-- Test Card --}}
<x-card title="Contoh Card Component" footer="Footer card di sini">
    Ini adalah isi konten card yang bisa diisi dengan apapun.
</x-card>

{{-- Test Badge --}}
<div class="mb-4">
    <x-badge color="primary">Primary</x-badge>
    <x-badge color="danger">Danger</x-badge>
    <x-badge color="success">Success</x-badge>
    <x-badge color="warning">Warning</x-badge>
</div>

{{-- Test Button --}}
<div class="mb-4">
    <x-button variant="primary" href="/tentang">Tombol Primary</x-button>
    <x-button variant="danger" href="/kontak">Tombol Danger</x-button>
    <x-button variant="outline-dark" href="/blog">Tombol Outline</x-button>
</div>

    <div class="p-5 mb-4 bg-dark text-white rounded-3">
        <div class="container-fluid py-3">
            <h1 class="display-5 fw-bold text-danger">🎓 Belajar Laravel 13</h1>
            <p class="col-md-8 fs-4">
                Selamat datang di modul praktikum Laravel. Mari belajar membangun aplikasi web modern bersama!
            </p>
            <a class="btn btn-danger btn-lg" href="/tentang" role="button">Mulai Belajar →</a>
        </div>
    </div>

    <div class="row g-4">
        @foreach ($fitur as $item)
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">{{ $item['icon'] }} {{ $item['judul'] }}</h5>
                        <p class="card-text">{{ $item['desc'] }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

@endsection

@push('styles')
<style>
    .card:hover { transform: translateY(-5px); transition: transform 0.3s ease; }
</style>
@endpush
