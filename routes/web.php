<?php

use Illuminate\Support\Facades\Route;

// Halaman Beranda
Route::get('/', function () {
    $fitur = [
        ['icon' => '🚀', 'judul' => 'MVC Architecture', 'desc' => 'Struktur kode yang rapi dan terorganisir'],
        ['icon' => '🗄', 'judul' => 'Eloquent ORM', 'desc' => 'Akses database dengan cara yang elegan'],
        ['icon' => '🎨', 'judul' => 'Blade Template', 'desc' => 'Template engine yang powerful dan fleksibel'],
        ['icon' => '🔐', 'judul' => 'Security', 'desc' => 'Fitur keamanan bawaan yang komprehensif'],
        ['icon' => '⚡', 'judul' => 'Artisan CLI', 'desc' => 'Command line tool untuk produktivitas'],
        ['icon' => '📦', 'judul' => 'Package Ecosystem', 'desc' => 'Ribuan paket siap pakai dari Composer'],
    ];
    return view('pages.home', compact('fitur'));
})->name('home');

// Halaman Tentang
Route::get('/tentang', function () {
    $tim = [
        ['nama' => 'Dina Budhi Utami, M.T.', 'peran' => 'Dosen Pengampu', 'foto' => null],
        ['nama' => 'Firayza', 'peran' => 'Asisten Lab', 'foto' => null],
        ['nama' => 'Fahmy', 'peran' => 'Asisten Lab', 'foto' => null],
    ];
    return view('pages.tentang', compact('tim'));
})->name('tentang');

// Halaman Kontak
Route::get('/kontak', function () {
    return view('pages.kontak');
})->name('kontak');

// Halaman Portofolio
Route::get('/portofolio', function () {
    $proyek = [
        ['judul' => 'Aplikasi Todo List', 'teknologi' => 'Laravel + MySQL', 'tahun' => '2024'],
        ['judul' => 'Website Toko Online', 'teknologi' => 'Laravel + Bootstrap', 'tahun' => '2024'],
        ['judul' => 'Sistem Absensi', 'teknologi' => 'Laravel + jQuery', 'tahun' => '2025'],
        ['judul' => 'API Manajemen Siswa', 'teknologi' => 'Laravel + Sanctum', 'tahun' => '2025'],
        ['judul' => 'Dashboard Admin', 'teknologi' => 'Laravel + Chart.js', 'tahun' => '2025'],
    ];
    return view('pages.portofolio', compact('proyek'));
})->name('portofolio');

// Halaman Blog
Route::get('/blog', function () {
    $artikel = [
        ['judul' => 'Mengenal Laravel 13', 'tanggal' => '01 Juni 2025', 'penulis' => 'Admin'],
        ['judul' => 'Cara Install Laravel di Windows', 'tanggal' => '05 Juni 2025', 'penulis' => 'Admin'],
        ['judul' => 'Belajar Blade Template', 'tanggal' => '10 Juni 2025', 'penulis' => 'Admin'],
        ['judul' => 'Eloquent ORM untuk Pemula', 'tanggal' => '15 Juni 2025', 'penulis' => 'Admin'],
    ];
    return view('pages.blog', compact('artikel'));
})->name('blog');
