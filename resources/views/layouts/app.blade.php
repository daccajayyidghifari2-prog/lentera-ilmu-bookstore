<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Lentera Ilmu Bookstore') | Lentera Ilmu</title>

    {{-- Bootstrap CSS --}}
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @stack('styles')
</head>

<body class="bg-light">

    {{-- Navbar --}}
    @include('partials.navbar')

    {{-- Konten Halaman --}}
    <main class="container py-4">
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('partials.footer')

    {{-- Bootstrap JavaScript --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

    {{-- Tombol Informasi Pemesanan --}}
    <div class="container text-center mb-4">
        <button type="button"
                class="btn btn-outline-dark"
                data-bs-toggle="modal"
                data-bs-target="#modalInfo">
            <i class="bi bi-info-circle me-2"></i>
            Informasi Pemesanan
        </button>
    </div>

    {{-- Modal Informasi Pemesanan --}}
    <div class="modal fade" id="modalInfo"
         tabindex="-1" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">
                        Informasi Pemesanan Buku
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
                    </p>

                    <ul>
                        <li>Pilih buku melalui halaman katalog.</li>
                        <li>Periksa ketersediaan buku sebelum memesan.</li>
                        <li>Isi formulir pemesanan dengan data yang benar.</li>
                        <li>Pilih metode pembayaran yang tersedia.</li>
                    </ul>

                    <p class="mb-0">
                        Terima kasih telah berbelanja di Lentera Ilmu Bookstore.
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

</body>
</html>