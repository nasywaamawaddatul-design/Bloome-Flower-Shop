
@extends('layout.user')

@section('title', 'Detail Pesanan')

@section('content')
<div class="container py-5">
    <h2 class="mb-2" style="color: #8e5a9e; font-weight: 700;">
         Detail Pesanan
    </h2>
    <p class="text-muted mb-4">Terima kasih sudah berbelanja di Bloomé Flower Shop 🌷</p>

    <div class="card shadow-sm mb-4" style="border: none; border-radius: 18px;">
        <div class="card-body">
            <h5 class="mb-3" style="color: #8e5a9e; font-weight: 700;">
             ♡ Informasi Pesanan
            </h5>
            <p><strong>ID Pesanan:</strong> #{{ $transaksi->id }}</p>
            <p><strong>Tanggal:</strong> {{ $transaksi->created_at->format('d-m-Y H:i') }}</p>
            <p><strong>Nama Penerima:</strong> {{ $transaksi->nama_penerima }}</p>
            <p><strong>Nomor HP:</strong> {{ $transaksi->no_hp }}</p>
            <p><strong>Alamat Pengiriman:</strong> {{ $transaksi->alamat }}</p>
            <p><strong>Metode Pembayaran:</strong> {{ $transaksi->metode_pembayaran }}</p>
            <p><strong>Status:</strong>
                <span class="badge bg-info text-dark">{{ $transaksi->status }}</span>
            </p>
        </div>
    </div>

    <div class="card shadow-sm" style="border: none; border-radius: 18px;">
        <div class="card-body">
            <h5 class="mb-3" style="color: #8e5a9e; font-weight: 700;">
             ♡ Produk yang Dipesan
            </h5>

            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transaksi->detailTransaksi as $detail)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $detail->nama_produk }}</td>
                                <td>Rp {{ number_format($detail->harga, 0, ',', '.') }}</td>
                                <td>{{ $detail->jumlah }}</td>
                                <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <h5 class="text-end mt-3" style="color: #8e5a9e; font-weight: 700;">
              Total Pembayaran: Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}
            </h5>

            <a href="{{ route('riwayat-pesanan.index') }}"
             class="btn mt-3"
             style="background-color: #d8b4e2; color: #4b3157; border-radius: 25px; padding: 10px 22px;">
              ← Kembali ke Riwayat Pesanan
            </a>
        </div>
    </div>
</div>
@endsection
