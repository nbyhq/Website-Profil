# 📦 Blade Component Library
### Modul Praktikum Pemrograman Web Berbasis Framework — Laravel 13
### Muhammad Nawa Bayhaqi (230102092)
### Tugas Praktikum IF23A

Dokumentasi ini menjelaskan cara penggunaan setiap Blade Component yang tersedia di proyek ini.
Semua component dapat digunakan di seluruh halaman yang menggunakan layout `layouts.app`.

---

## Daftar Component

| Component | Tag | Deskripsi |
|-----------|-----|-----------|
| Alert | `<x-alert>` | Notifikasi pesan dengan beberapa tipe warna |
| Card | `<x-card>` | Kotak konten dengan slot, title, dan footer opsional |
| Badge | `<x-badge>` | Label kecil dengan warna Bootstrap yang dapat dikustomisasi |
| Button | `<x-button>` | Tombol berbasis `<a>` dengan berbagai variant Bootstrap |
| Breadcrumb | `<x-breadcrumb>` | Navigasi hierarki halaman |

---

## 1. Alert Component

Komponen notifikasi untuk menampilkan pesan kepada pengguna. Mendukung 4 tipe tampilan dengan ikon otomatis.

**Lokasi file:**
```
resources/views/components/alert.blade.php
```

**Template:**
```blade
<div class="alert alert-{{ $type }} alert-dismissible fade show" role="alert">
    @if ($type === 'success') ✅
    @elseif ($type === 'danger') ❌
    @elseif ($type === 'warning') ⚠️
    @else 💡
    @endif
    {{ $message }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
```

**Props:**

| Prop | Tipe | Default | Keterangan |
|------|------|---------|------------|
| `type` | string | `info` | Tipe alert: `success`, `danger`, `warning`, `info` |
| `message` | string | — | Pesan yang akan ditampilkan |

**Cara penggunaan:**
```blade
<x-alert type="success" message="Data berhasil disimpan!" />
<x-alert type="danger" message="Terjadi kesalahan, coba lagi." />
<x-alert type="warning" message="Perhatian! Periksa kembali data Anda." />
<x-alert type="info" message="Sistem akan maintenance pukul 22.00." />
```

**Ikon otomatis berdasarkan tipe:**
| Tipe | Ikon |
|------|------|
| `success` | ✅ |
| `danger` | ❌ |
| `warning` | ⚠️ |
| `info` (default) | 💡 |

---

## 2. Card Component

Komponen kotak konten fleksibel dengan dukungan `$slot` untuk isi konten, serta prop opsional untuk title dan footer.

**Lokasi file:**
```
resources/views/components/card.blade.php
```

**Template:**
```blade
@props(['title' => '', 'footer' => ''])

<div class="card shadow-sm mb-4">
    @if ($title)
        <div class="card-header fw-bold">{{ $title }}</div>
    @endif
    <div class="card-body">
        {{ $slot }}
    </div>
    @if ($footer)
        <div class="card-footer text-muted">{{ $footer }}</div>
    @endif
</div>
```

**Props:**

| Prop | Tipe | Default | Keterangan |
|------|------|---------|------------|
| `title` | string | `''` | Judul di header card. Jika kosong, header tidak ditampilkan |
| `footer` | string | `''` | Teks di footer card. Jika kosong, footer tidak ditampilkan |
| `slot` | HTML/teks | — | Konten utama (body) card |

**Cara penggunaan:**
```blade
{{-- Card tanpa header dan footer --}}
<x-card>
    Ini konten sederhana tanpa header.
</x-card>

{{-- Card dengan title saja --}}
<x-card title="Judul Card">
    <p>Isi konten card di sini.</p>
</x-card>

{{-- Card lengkap dengan title dan footer --}}
<x-card title="Profil Mahasiswa" footer="Terakhir diperbarui: hari ini">
    <p>Nama: Andi Pratama</p>
    <p>NIM: 12345678</p>
</x-card>

{{-- Card dengan konten HTML --}}
<x-card title="Contoh Card Component" footer="Footer card di sini">
    Ini adalah isi konten card yang bisa diisi dengan apapun.
</x-card>
```

---

## 3. Badge Component

Komponen label kecil untuk menandai status, kategori, atau informasi singkat. Konten diisi menggunakan `$slot`.

**Lokasi file:**
```
resources/views/components/badge.blade.php
```

**Template:**
```blade
@props(['color' => 'primary'])

<span class="badge bg-{{ $color }}">{{ $slot }}</span>
```

**Props:**

| Prop | Tipe | Default | Keterangan |
|------|------|---------|------------|
| `color` | string | `primary` | Warna badge mengikuti kelas Bootstrap: `primary`, `secondary`, `success`, `danger`, `warning`, `info`, `dark`, `light` |
| `slot` | teks | — | Teks yang ditampilkan di dalam badge |

**Cara penggunaan:**
```blade
<x-badge color="primary">Primary</x-badge>
<x-badge color="danger">Danger</x-badge>
<x-badge color="success">Success</x-badge>
<x-badge color="warning">Warning</x-badge>
<x-badge color="info">Info</x-badge>
<x-badge color="dark">Dark</x-badge>
```

**Contoh penggunaan di dalam teks:**
```blade
<h5>
    Status Mahasiswa: <x-badge color="success">Aktif</x-badge>
</h5>

<p>Kategori: <x-badge color="primary">Laravel</x-badge></p>
```

**Contoh dengan data dinamis:**
```blade
<x-badge color="{{ $status === 'aktif' ? 'success' : 'danger' }}">
    {{ $status }}
</x-badge>
```

---

## 4. Button Component

Komponen tombol berbasis tag `<a>` dengan berbagai variant warna Bootstrap. Konten label diisi menggunakan `$slot`.

**Lokasi file:**
```
resources/views/components/button.blade.php
```

**Template:**
```blade
@props(['variant' => 'primary', 'href' => '#'])

<a href="{{ $href }}" class="btn btn-{{ $variant }}">
    {{ $slot }}
</a>
```

**Props:**

| Prop | Tipe | Default | Keterangan |
|------|------|---------|------------|
| `variant` | string | `primary` | Gaya tombol Bootstrap: `primary`, `secondary`, `danger`, `success`, `warning`, `outline-dark`, `outline-primary`, dll |
| `href` | string | `#` | URL tujuan saat tombol diklik |
| `slot` | teks | — | Label teks yang ditampilkan di tombol |

**Cara penggunaan:**
```blade
{{-- Tombol solid --}}
<x-button variant="primary" href="/tentang">Tombol Primary</x-button>
<x-button variant="danger" href="/kontak">Tombol Danger</x-button>
<x-button variant="success" href="/beranda">Tombol Success</x-button>

{{-- Tombol outline --}}
<x-button variant="outline-dark" href="/blog">Tombol Outline</x-button>
<x-button variant="outline-primary" href="/">Kembali</x-button>

{{-- Tombol dengan named route --}}
<x-button variant="primary" href="{{ route('home') }}">Beranda</x-button>
<x-button variant="secondary" href="{{ route('tentang') }}">Tentang</x-button>
```

> **Catatan:** Component ini menggunakan tag `<a>` sehingga cocok untuk navigasi antar halaman. Untuk submit form, gunakan tag `<button type="submit">` langsung.

---

## 5. Breadcrumb Component

Komponen navigasi hierarki untuk menunjukkan posisi halaman saat ini. Menerima array dengan format `['Label' => 'url']`. Item terakhir otomatis ditandai sebagai halaman aktif.

**Lokasi file:**
```
resources/views/components/breadcrumb.blade.php
```

**Template:**
```blade
@props(['links' => []])

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        @foreach ($links as $label => $url)
            @if ($loop->last)
                <li class="breadcrumb-item active">{{ $label }}</li>
            @else
                <li class="breadcrumb-item">
                    <a href="{{ $url }}">{{ $label }}</a>
                </li>
            @endif
        @endforeach
    </ol>
</nav>
```

**Props:**

| Prop | Tipe | Default | Keterangan |
|------|------|---------|------------|
| `links` | array | `[]` | Array asosiatif dengan format `['Label' => 'url']`. Item terakhir otomatis menjadi item aktif (tanpa link) |

**Cara penggunaan:**
```blade
{{-- 2 level --}}
<x-breadcrumb :links="['Beranda' => '/']" />

{{-- 3 level --}}
<x-breadcrumb :links="['Beranda' => '/', 'Dashboard' => '#', 'Home' => '#']" />

{{-- Dengan named route --}}
<x-breadcrumb :links="[
    'Beranda' => route('home'),
    'Tentang' => route('tentang'),
    'Tim' => '#'
]" />
```

**Contoh penggunaan di dalam halaman:**
```blade
@section('content')
    <x-breadcrumb :links="['Beranda' => '/', 'Tentang Kami' => '#']" />

    <h1>Tentang Kami</h1>
    ...
@endsection
```

> **Catatan:** Item **terakhir** di array selalu dijadikan item aktif (tidak punya link). Pastikan item terakhir adalah nama halaman yang sedang dibuka.

---

## Contoh Penggunaan Lengkap

Berikut contoh menggunakan semua component sekaligus di satu halaman (seperti di `home.blade.php`):

```blade
@extends('layouts.app')
@section('title', 'Beranda')

@section('content')

    {{-- Alert --}}
    <x-alert type="success" message="Selamat datang di Laravel 13!" />

    {{-- Breadcrumb --}}
    <x-breadcrumb :links="['Beranda' => '/', 'Dashboard' => '#', 'Home' => '#']" />

    {{-- Card --}}
    <x-card title="Contoh Card Component" footer="Footer card di sini">
        Ini adalah isi konten card yang bisa diisi dengan apapun.
    </x-card>

    {{-- Badge --}}
    <div class="mb-4">
        <x-badge color="primary">Primary</x-badge>
        <x-badge color="danger">Danger</x-badge>
        <x-badge color="success">Success</x-badge>
        <x-badge color="warning">Warning</x-badge>
    </div>

    {{-- Button --}}
    <div class="mb-4">
        <x-button variant="primary" href="/tentang">Tombol Primary</x-button>
        <x-button variant="danger" href="/kontak">Tombol Danger</x-button>
        <x-button variant="outline-dark" href="/blog">Tombol Outline</x-button>
    </div>

@endsection
```

---

## Cara Membuat Component Baru

```bash
# Component dengan class PHP
php artisan make:component NamaComponent

# Component tanpa class (anonymous)
php artisan make:component NamaComponent --view
```

Perintah ini otomatis membuat:
- `app/View/Components/NamaComponent.php`
- `resources/views/components/nama-component.blade.php`

---

## Informasi Proyek

| | |
|---|---|
| **Framework** | Laravel 13 |
| **PHP** | 8.3+ |
| **CSS Framework** | Bootstrap 5 |
| **Bundler** | Vite |
| **Mata Kuliah** | Pemrograman Web Berbasis Framework |
| **Kelas** | IF23A |
| **Disusun oleh** | Dina Budhi Utami, S.Kom., M.T. |
