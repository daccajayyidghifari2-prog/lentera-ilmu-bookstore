@extends('layouts.app')

@section('title', 'Katalog Buku')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Katalog Buku</h1>
        <p class="text-secondary mb-0">
            Temukan buku favoritmu di Lentera Ilmu Bookstore.
        </p>
    </div>
    <span class="badge text-bg-dark">
        {{ count($daftarMenu) }} Koleksi Buku
    </span>
</div>

{{-- NOTIFIKASI SUCCESS --}}
<x-notifikasi
    tipe="success"
    pesan="Berhasil! Katalog buku berhasil ditampilkan."
/>

{{-- NOTIFIKASI WARNING --}}
<x-notifikasi
    tipe="warning"
    pesan="Perhatian! Beberapa buku sedang memiliki stok terbatas."
/>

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

{{-- TABEL KATALOG BUKU --}}
<div class="mt-5">

    <h2 class="h5 fw-bold mb-3">Ringkasan Katalog Buku</h2>

    <div class="table-responsive">

        <table class="table table-striped table-hover align-middle">

            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Nama Buku</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th class="text-end">Harga</th>
                </tr>
            </thead>

            <tbody>

                @foreach ($daftarMenu as $m)

                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $m['nama'] }}</td>
                        <td>{{ $m['kategori'] }}</td>
                        <td>
                            <span class="badge text-bg-{{ $m['tersedia'] ? 'success' : 'secondary' }}">
                                {{ $m['tersedia'] ? 'Tersedia' : 'Habis' }}
                            </span>
                        </td>
                        <td class="text-end">
                            Rp {{ number_format($m['harga'], 0, ',', '.') }}
                        </td>
                    </tr>

                @endforeach

            </tbody>

        </table>

    </div>
</div>

@endsection