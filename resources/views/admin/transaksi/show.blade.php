
@extends('layout.admin')

@section('title', 'Detail Transaksi')
@section('subtitle', 'Informasi lengkap pesanan pelanggan')
@section('content')

<div class="card">
    <div class="card-body">
    <h4 class="mb-4">Detail Pesanan</h4>
    @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
    <p><strong>ID Transaksi:</strong> #{{ $transaksi->id }}</p>
    <p><strong>Nama Pembeli:</strong> {{ $transaksi->user->name ?? $transaksi->nama_penerima }}</p>
    <p><strong>Nomor HP:</strong> {{ $transaksi->no_hp }}</p>
    <p><strong>Alamat Pengiriman:</strong> {{ $transaksi->alamat }}</p>
    <p><strong>Tanggal Transaksi:</strong> {{ $transaksi->created_at->format('d-m-Y H:i') }}</p>
    <p><strong>Metode Pembayaran:</strong> {{ $transaksi->metode_pembayaran }}</p>
   <p><strong>Status Pesanan:</strong></p>

<form action="{{ route('admin.transaksi.updateStatus', $transaksi->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="d-flex gap-2">
        <select name="status" class="form-select" style="max-width: 300px;">
            <option value="Menunggu Konfirmasi" {{ $transaksi->status == 'Menunggu Konfirmasi' ? 'selected' : '' }}>Menunggu Konfirmasi</option>
            <option value="Diproses" {{ $transaksi->status == 'Diproses' ? 'selected' : '' }}>Diproses</option>
            <option value="Dikirim" {{ $transaksi->status == 'Dikirim' ? 'selected' : '' }}>Dikirim</option>
            <option value="Selesai" {{ $transaksi->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
            <option value="Dibatalkan" {{ $transaksi->status == 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
        </select>

        <button type="submit" class="btn btn-primary">
            Simpan Status
        </button>
    </div>
</form>

    <hr>

<h5 class="mt-4 mb-3">Produk yang Dibeli</h5>

<div class="table-responsive">
    <table class="table table-bordered table-hover">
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

<div class="text-end mt-3">
    <h5>
        Total Pembayaran:
        Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}
    </h5>
</div>

<hr>

<a href="{{ route('admin.transaksi.index') }}" class="btn btn-secondary">
    Kembali ke Data Penjualan
</a>
    </div>
</div>

@endsection