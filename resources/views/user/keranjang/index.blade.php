
@extends('layout.user')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="container section-padding">
    <div class="section-title text-center">
        <h2>Keranjang Belanja</h2>
        <p>Periksa kembali bunga pilihanmu sebelum checkout.</p>
    </div>

    <div class="table-card-custom">
        @if (count($keranjang) > 0)
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Foto</th>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @php $total = 0; @endphp

                        @foreach ($keranjang as $item)
                            @php
                                $subtotal = $item['harga'] * $item['jumlah'];
                                $total += $subtotal;
                            @endphp

                            <tr>
                                <td>
                                    @if ($item['foto'])
                                        <img
                                            src="{{ asset('storage/' . $item['foto']) }}"
                                            width="70"
                                            height="70"
                                            style="object-fit: cover;"
                                            class="rounded"
                                            alt="{{ $item['nama'] }}"
                                        >
                                    @else
                                        Tidak ada foto
                                    @endif
                                </td>

                                <td>{{ $item['nama'] }}</td>

                                <td>
                                    Rp {{ number_format($item['harga'], 0, ',', '.') }}
                                </td>

                                <td>{{ $item['jumlah'] }}</td>

                                <td>
                                    Rp {{ number_format($subtotal, 0, ',', '.') }}
                                </td>

                                <td>
                                    <form action="{{ route('keranjang.hapus', $item['id']) }}"
                                          method="POST">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="text-end mt-4">
                <h4>
                    Total:
                    Rp {{ number_format($total, 0, ',', '.') }}
                </h4>
            </div>
            <div class="text-end mt-3">
                 <a href="{{ route('checkout.index') }}"
                 class="btn-custom btn-custom-primary">
                 Lanjut ke Checkout
            </a>
            </div>
        @else
            <div class="text-center py-4">
                <h5>Keranjang masih kosong</h5>
                <p class="text-muted">
                    Yuk, pilih bunga cantik favoritmu!
                </p>

                <a href="{{ route('user.katalog-buku') }}"
                   class="btn-custom btn-custom-primary">
                    Lihat Katalog Bunga
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
