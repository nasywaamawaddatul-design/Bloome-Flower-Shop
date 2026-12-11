
@extends('layout.user')

@section('title', 'Checkout')

@section('content')
<div class="container section-padding">

    <div class="section-title text-center">
        <h2>Checkout Pesanan</h2>
        <p>Lengkapi data penerima bunga kesayanganmu.</p>
    </div>

    <div class="row g-4">

        <div class="col-md-7">
            <div class="table-card-custom text-start">
                <h4 class="mb-4">Data Penerima</h4>

                <form action="{{ route('checkout.proses') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Nama Penerima</label>
                        <input
                            type="text"
                            name="nama_penerima"
                            class="form-control"
                            value="{{ old('nama_penerima', auth()->user()->name) }}"
                            required
                        >
                        @error('nama_penerima')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nomor HP</label>
                        <input
                            type="text"
                            name="no_hp"
                            class="form-control"
                            value="{{ old('no_hp') }}"
                            placeholder="Contoh: 081234567890"
                            required
                        >
                        @error('no_hp')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat Pengiriman</label>
                        <textarea
                            name="alamat"
                            class="form-control"
                            rows="4"
                            required
                        >{{ old('alamat') }}</textarea>
                        @error('alamat')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Metode Pembayaran</label>
                        <input
                            type="text"
                            class="form-control"
                            value="Cash on Delivery (COD)"
                            readonly
                        >
                    </div>

                    <button type="submit" class="btn-custom btn-custom-primary">
                        Buat Pesanan Sekarang
                    </button>
                </form>
            </div>
        </div>

        <div class="col-md-5">
            <div class="table-card-custom text-start">
                <h4 class="mb-4">Ringkasan Pesanan</h4>

                @foreach ($keranjang as $item)
                    <div class="d-flex justify-content-between mb-3">
                        <div>
                            <strong>{{ $item['nama'] }}</strong>
                            <p class="text-muted mb-0">
                                {{ $item['jumlah'] }} ×
                                Rp {{ number_format($item['harga'], 0, ',', '.') }}
                            </p>
                        </div>

                        <strong>
                            Rp {{ number_format($item['harga'] * $item['jumlah'], 0, ',', '.') }}
                        </strong>
                    </div>
                @endforeach

                <hr>

                <div class="d-flex justify-content-between">
                    <h5>Total Pembayaran</h5>
                    <h5 class="text-primary">
                        Rp {{ number_format($total, 0, ',', '.') }}
                    </h5>
                </div>

                <p class="text-muted mt-3 mb-0">
                    Pembayaran dilakukan saat pesanan diterima.
                </p>
            </div>
        </div>

    </div>
</div>
@endsection
