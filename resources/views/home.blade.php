@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

@include('partials.header-halaman', [
    'judul' => 'Selamat Datang di Lentera Ilmu Bookstore'
])

{{-- Bagian Hero --}}
<section class="p-5 mb-4 bg-white rounded-3 shadow-sm text-center">
    <h1 class="display-5 fw-bold">Lentera Ilmu Bookstore</h1>

    <p class="lead text-secondary">
        Temukan Inspirasi, Bangun Pengetahuan.
    </p>

    <p class="text-body-secondary">
        Temukan berbagai pilihan buku menarik, mulai dari novel,
        pengembangan diri, hingga buku teknologi dan pendidikan.
    </p>

    <a href="{{ route('menu.index') }}" class="btn btn-dark btn-lg">
        <i class="bi bi-book-half me-2"></i>
        Lihat Katalog Buku
    </a>
</section>

{{-- Grid Kartu Buku --}}
<div class="mb-4">
    <h3 class="fw-bold">Rekomendasi Buku</h3>
    <p class="text-body-secondary">
        Pilihan buku untuk menambah wawasan dan inspirasi.
    </p>
</div>

<div class="row g-3">
    @foreach ($daftarMenu as $m)
        <div class="col-12 col-md-6 col-lg-4">
            <x-kartu-menu
                :judul="$m['nama']"
                :harga="$m['harga']"
                :tersedia="$m['tersedia']"
                :kategori="$m['kategori']"
                :href="route('menu.show', $m['id'])"
            >
                {{ $m['deskripsi'] }}
            </x-kartu-menu>
        </div>
    @endforeach
</div>

<div class="text-center mt-4">
    <a href="{{ route('menu.index') }}" class="btn btn-outline-dark">
        Lihat Semua Buku
    </a>
</div>

@endsection