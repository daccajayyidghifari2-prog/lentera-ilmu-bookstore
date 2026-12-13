@extends('layouts.app')

@section('title', $menu['nama'])

@section('content')

{{-- Breadcrumb --}}
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="{{ route('home') }}">Beranda</a>
        </li>

        <li class="breadcrumb-item">
            <a href="{{ route('menu.index') }}">Katalog Buku</a>
        </li>

        <li class="breadcrumb-item active" aria-current="page">
            {{ $menu['nama'] }}
        </li>
    </ol>
</nav>

{{-- Detail Buku --}}
<div class="row g-4">

    {{-- Bagian Foto Buku --}}
    <div class="col-md-5">
        <div class="bg-light border rounded-3 p-5 text-center h-100 d-flex flex-column justify-content-center align-items-center">
            <i class="bi bi-book-half display-1 text-secondary mb-3"></i>

            <h5 class="text-secondary">
                {{ $menu['nama'] }}
            </h5>

            <small class="text-body-secondary">
                Gambar sampul buku
            </small>
        </div>
    </div>

    {{-- Informasi Buku --}}
    <div class="col-md-7">

        <span class="badge text-bg-dark mb-2">
            {{ $menu['kategori'] }}
        </span>

        <h1 class="h2 fw-bold">
            {{ $menu['nama'] }}
        </h1>

        <p class="fs-4 fw-semibold text-danger">
            Rp {{ number_format($menu['harga'], 0, ',', '.') }}
        </p>

        <hr>

        <h5 class="fw-bold">Deskripsi Buku</h5>

        <p class="text-body-secondary">
            {{ $menu['deskripsi'] }}
        </p>

        <div class="mb-3">
            <strong>Status:</strong>

            @if ($menu['tersedia'])
                <span class="badge text-bg-success">Tersedia</span>
            @else
                <span class="badge text-bg-secondary">Stok Habis</span>
            @endif
        </div>

        @if ($menu['tersedia'])
            <a href="{{ route('pesan.create', ['menu' => $menu['nama']]) }}"
               class="btn btn-dark">
                <i class="bi bi-cart-plus me-2"></i>
                Pesan Buku Sekarang
            </a>
        @else
            <button class="btn btn-secondary" disabled>
                Stok Sedang Habis
            </button>
        @endif

        <a href="{{ route('menu.index') }}" class="btn btn-outline-secondary ms-2">
            Kembali ke Katalog
        </a>

    </div>
</div>

@endsection