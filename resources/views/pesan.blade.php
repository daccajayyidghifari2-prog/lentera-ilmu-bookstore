@extends('layouts.app')

@section('title', 'Pemesanan Buku')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-7">

        <h1 class="h3 fw-bold mb-2">Form Pemesanan Buku</h1>

        <p class="text-body-secondary mb-4">
            Silakan lengkapi data berikut untuk melakukan pemesanan buku.
        </p>

        @include('partials.flash')

        {{-- Pesan Validasi --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Periksa kembali isian berikut:</strong>

                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Form Pemesanan --}}
        <form action="{{ route('pesan.store') }}"
              method="POST"
              novalidate
              class="card card-body shadow-sm">

            @csrf

            {{-- Nama Pemesan --}}
            <div class="mb-3">
                <label for="nama" class="form-label">Nama Lengkap</label>

                <input type="text"
                       id="nama"
                       name="nama"
                       value="{{ old('nama') }}"
                       class="form-control @error('nama') is-invalid @enderror"
                       placeholder="Masukkan nama lengkap">

                @error('nama')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Email --}}
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>

                <input type="email"
                       id="email"
                       name="email"
                       value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror"
                       placeholder="contoh@email.com">

                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Nomor Telepon --}}
            <div class="mb-3">
                <label for="telepon" class="form-label">Nomor Telepon</label>

                <input type="text"
                       id="telepon"
                       name="telepon"
                       inputmode="numeric"
                       maxlength="13"
                       value="{{ old('telepon') }}"
                       class="form-control @error('telepon') is-invalid @enderror"
                       placeholder="Masukkan nomor telepon">

                @error('telepon')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Pilihan Buku dan Jumlah --}}
            <div class="row">

                <div class="col-md-8 mb-3">
                    <label for="menu" class="form-label">Pilih Buku</label>

                    <select id="menu"
                            name="menu"
                            class="form-select @error('menu') is-invalid @enderror">

                        <option value="">-- Pilih buku --</option>

                        @foreach ($daftarMenu as $m)
                            <option value="{{ $m }}"
                                @selected(old('menu', request('menu')) === $m)>
                                {{ $m }}
                            </option>
                        @endforeach

                    </select>

                    @error('menu')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label for="jumlah" class="form-label">Jumlah</label>

                    <input type="number"
                           id="jumlah"
                           name="jumlah"
                           min="1"
                           max="20"
                           value="{{ old('jumlah', 1) }}"
                           class="form-control @error('jumlah') is-invalid @enderror">

                    @error('jumlah')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            {{-- Metode Pembayaran --}}
            <div class="mb-3">

                <label class="form-label d-block">
                    Metode Pembayaran
                </label>

                <div class="form-check">
                    <input class="form-check-input"
                           type="radio"
                           name="metode_bayar"
                           id="tunai"
                           value="tunai"
                           @checked(old('metode_bayar') === 'tunai')>

                    <label class="form-check-label" for="tunai">
                        Tunai
                    </label>
                </div>

                <div class="form-check">
                    <input class="form-check-input"
                           type="radio"
                           name="metode_bayar"
                           id="transfer"
                           value="transfer"
                           @checked(old('metode_bayar') === 'transfer')>

                    <label class="form-check-label" for="transfer">
                        Transfer
                    </label>
                </div>

                <div class="form-check">
                    <input class="form-check-input"
                           type="radio"
                           name="metode_bayar"
                           id="qris"
                           value="qris"
                           @checked(old('metode_bayar') === 'qris')>

                    <label class="form-check-label" for="qris">
                        QRIS
                    </label>
                </div>

                @error('metode_bayar')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror

            </div>

            {{-- Catatan --}}
            <div class="mb-3">
                <label for="catatan" class="form-label">
                    Catatan (Opsional)
                </label>

                <textarea id="catatan"
                          name="catatan"
                          rows="3"
                          class="form-control @error('catatan') is-invalid @enderror"
                          placeholder="Tambahkan catatan jika diperlukan">{{ old('catatan') }}</textarea>

                @error('catatan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Tombol --}}
            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-dark">
                    <i class="bi bi-cart-check me-2"></i>
                    Kirim Pesanan
                </button>

                <a href="{{ route('menu.index') }}"
                   class="btn btn-outline-secondary">
                    Kembali ke Katalog
                </a>
            </div>

        </form>

    </div>
</div>

@endsection