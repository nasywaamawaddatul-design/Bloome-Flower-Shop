
@extends('layout.admin')

@section('title', 'Data Penjualan')
@section('subtitle', 'Daftar transaksi pesanan Bloomé Flower Shop')

@section('content')
<div class="card">
    <div class="card-body">
        <h4 class="mb-4">Data Penjualan</h4>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Transaksi</th>
                        <th>Nama Pembeli</th>
                        <th>Tanggal</th>
                        <th>Total Harga</th>
                        <th>Pembayaran</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($transaksi as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>#{{ $item->id }}</td>
                            <td>{{ $item->user->name ?? $item->nama_penerima }}</td>
                            <td>
                                {{ $item->created_at->format('d-m-Y H:i') }}
                            </td>
                            <td>
                                Rp {{ number_format($item->total_harga, 0, ',', '.') }}
                            </td>
                            <td>{{ $item->metode_pembayaran }}</td>
                            <td>
                                <span class="badge bg-warning text-dark">
                                    {{ $item->status }}
                                </span>
                            </td>
                            <td>
                             <a href="{{ route('admin.transaksi.show', $item->id) }}"
                                class="btn btn-sm btn-primary">
                               Detail
                             </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">
                                Belum ada transaksi penjualan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
