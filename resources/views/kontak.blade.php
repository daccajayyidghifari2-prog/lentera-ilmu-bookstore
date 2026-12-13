@extends('layouts.app')

@section('title', 'Kontak')

@section('content')

<div class="container py-4">

    {{-- Informasi Kontak --}}
    <div class="mb-4">
        <h1 class="h3 fw-bold">Hubungi Kami</h1>

        <p class="text-body-secondary">
            Punya pertanyaan atau ingin mengetahui informasi lebih lanjut
            mengenai produk buku kami? Silakan hubungi Lentera Ilmu Bookstore.
        </p>
    </div>

    {{-- Kartu Informasi Kontak --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">Informasi Kontak</h5>

            <p>
                <i class="bi bi-shop me-2"></i>
                <strong>Nama Toko:</strong> Lentera Ilmu Bookstore
            </p>

            <p>
                <i class="bi bi-envelope me-2"></i>
                <strong>Email:</strong> Informasi email segera tersedia.
            </p>

            <p class="mb-0">
                <i class="bi bi-telephone me-2"></i>
                <strong>Telepon:</strong> Informasi nomor telepon segera tersedia.
            </p>

        </div>
    </div>

    {{-- Tombol Syarat dan Ketentuan --}}
    <button type="button"
            class="btn btn-dark"
            data-bs-toggle="modal"
            data-bs-target="#modalSyarat">
        Syarat dan Ketentuan
    </button>

    {{-- Modal Syarat dan Ketentuan --}}
    <div class="modal fade" id="modalSyarat"
         tabindex="-1" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title fw-bold">
                        Syarat dan Ketentuan
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Tutup">
                    </button>
                </div>

                <div class="modal-body">

                    <p>
                        Selamat datang di Lentera Ilmu Bookstore.
                        Sebelum melakukan pemesanan, silakan membaca
                        syarat dan ketentuan berikut.
                    </p>

                    <ol>
                        <li>Pelanggan wajib memberikan informasi pemesanan yang benar dan lengkap.</li>

                        <li>Pelanggan dapat memilih buku berdasarkan katalog yang tersedia.</li>

                        <li>Pesanan akan diproses setelah data pemesanan diterima.</li>

                        <li>Pembayaran dilakukan sesuai dengan harga buku yang tertera.</li>

                        <li>Ketersediaan buku mengikuti stok yang ditampilkan pada katalog.</li>

                        <li>Pelanggan diharapkan memeriksa kondisi buku setelah diterima.</li>
                    </ol>

                    <p>
                        Dengan menggunakan layanan Lentera Ilmu Bookstore,
                        pelanggan dianggap telah membaca dan menyetujui
                        syarat dan ketentuan tersebut.
                    </p>

                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Tutup
                    </button>
                </div>

            </div>
        </div>
    </div>

</div>

@endsection