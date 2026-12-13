@props([
    'judul',
    'harga',
    'tersedia' => true,
    'href' => '#',
    'kategori' => 'Buku'
])

<div class="card h-100 shadow-sm border-0">

    <div class="card-body d-flex flex-column">

        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">

            <span class="badge text-bg-light border">
                {{ $kategori }}
            </span>

            <span class="badge text-bg-{{ $tersedia ? 'success' : 'secondary' }}">
                {{ $tersedia ? 'Tersedia' : 'Habis' }}
            </span>

        </div>

        <h5 class="card-title fw-bold">
            {{ $judul }}
        </h5>

        <p class="fw-semibold text-danger mb-2">
            Rp {{ number_format($harga, 0, ',', '.') }}
        </p>

        <div class="card-text text-body-secondary mb-3">
            {{ $slot }}
        </div>

        <a href="{{ $href }}"
           class="btn btn-outline-dark mt-auto">
            Lihat Detail Buku
        </a>

    </div>
</div>