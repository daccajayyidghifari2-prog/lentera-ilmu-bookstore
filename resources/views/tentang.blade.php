@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')

@include('partials.header-halaman', [
    'judul' => 'Tentang Lentera Ilmu Bookstore'
])

<div class="row g-4">

    {{-- Kolom Utama --}}
    <div class="col-lg-8">
        <div class="p-4 bg-white border rounded-3 h-100">

            <h2 class="fw-bold mb-3">
                Mengenal Lentera Ilmu
            </h2>

            <p>
                Lentera Ilmu Bookstore merupakan toko buku yang hadir
                untuk menyediakan berbagai pilihan bacaan bagi masyarakat.
                Kami percaya bahwa buku merupakan salah satu sumber
                pengetahuan, inspirasi, dan pengembangan diri.
            </p>

            <p>
                Kami menyediakan berbagai kategori buku, mulai dari novel,
                pengembangan diri, filsafat, teknologi, hingga pendidikan.
                Setiap kategori diharapkan dapat memenuhi kebutuhan pembaca
                dengan minat yang beragam.
            </p>

            <p class="mb-0">
                Melalui Lentera Ilmu Bookstore, kami ingin mendorong
                kebiasaan membaca serta membantu masyarakat memperoleh
                pengetahuan dan wawasan yang lebih luas.
            </p>

        </div>
    </div>

    {{-- Kolom Samping --}}
    <div class="col-lg-4">
        <div class="p-4 bg-white border rounded-3 h-100">

            <h5 class="fw-bold mb-3">
                Layanan Kami
            </h5>

            <ul class="list-unstyled mb-0">

                <li class="mb-3">
                    <i class="bi bi-book text-dark me-2"></i>
                    Beragam pilihan kategori buku
                </li>

                <li class="mb-3">
                    <i class="bi bi-cart-check text-dark me-2"></i>
                    Pemesanan buku secara online
                </li>

                <li class="mb-3">
                    <i class="bi bi-credit-card text-dark me-2"></i>
                    Pilihan metode pembayaran
                </li>

                <li>
                    <i class="bi bi-info-circle text-dark me-2"></i>
                    Informasi ketersediaan buku
                </li>

            </ul>

        </div>
    </div>

</div>

{{-- Slogan --}}
<div class="mt-4 p-4 bg-dark text-white rounded-3 text-center">
    <h4 class="fw-bold mb-2">
        Temukan Inspirasi, Bangun Pengetahuan.
    </h4>

    <p class="mb-0 text-white-50">
        Satu buku dapat membuka banyak jendela dunia.
    </p>
</div>

@endsection
