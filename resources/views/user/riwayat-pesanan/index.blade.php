
@extends('layout.user')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">Riwayat Pesanan Saya</h2>

    @if ($transaksi->isEmpty())
        <div class="alert alert-info">
            Kamu belum memiliki pesanan.
        </div>

        <a href="{{ route('user.katalog-buku') }}" class="btn btn-primary">
            Belanja Sekarang
        </a>
    @else
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Pesanan</th>
                        <th>Tanggal</th>
                        <th>Total Pembayaran</th>
                        <th>Metode Pembayaran</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($transaksi as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>#{{ $item->id }}</td>
                            <td>{{ $item->created_at->format('d-m-Y H:i') }}</td>
                            <td>Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                            <td>{{ $item->metode_pembayaran }}</td>
                            <td>
                                <span class="badge bg-info text-dark">
                                    {{ $item->status }}
                                </span>
                            </td>
                            <td>
                                 <a href="{{ route('riwayat-pesanan.show', $item->id) }}"
                                 class="btn btn-sm btn-primary">
                                 Detail
                             </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
