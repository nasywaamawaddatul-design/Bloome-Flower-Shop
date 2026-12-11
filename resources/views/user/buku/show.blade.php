
@extends('layout.user')

@section('title', 'Detail Produk')

@section('content')
    <div class="container section-padding">
        <div class="table-card-custom text-start">
            <div class="row g-4 align-items-center">

                <div class="col-md-4">
                    @if ($buku->cover)
                        <img
                            src="{{ asset('storage/' . $buku->cover) }}"
                            alt="{{ $buku->judul }}"
                            class="img-fluid rounded"
                        >
                    @else
                        <p class="text-muted">Belum ada foto produk.</p>
                    @endif
                </div>

                <div class="col-md-8">
                    <h3>{{ $buku->judul }}</h3>

                    <p>
                        <strong>Kategori:</strong>
                        {{ $buku->kategori->nama_kategori }}
                    </p>

                    <p>
                        <strong>Deskripsi:</strong>
                        {{ $buku->deskripsi ?: 'Belum ada deskripsi produk.' }}
                    </p>

                    <h4 class="text-primary">
                        Rp {{ number_format($buku->harga, 0, ',', '.') }}
                    </h4>

                    <p>
                        <strong>Stok:</strong>
                        {{ $buku->stok }}
                    </p>

                    @if ($buku->stok > 0)
                        <span class="badge-table success">Tersedia</span>
                    @else
                        <span class="badge-table failed">Habis</span>
                    @endif


                    @if ($buku->stok > 0)
                          <form id="form-keranjang"
                          action="{{ route('keranjang.tambah', $buku->id) }}"
                          method="POST"
                          class="mt-3">

                      @csrf

                          <label for="jumlah" class="form-label">
                             Jumlah Bunga
                         </label>

                    <input
                         type="number"
                         name="jumlah"
                          id="jumlah"
                         class="form-control"
                          value="1"
                          min="1"
                          max="{{ $buku->stok }}"
                          style="max-width: 120px;"
                         required
                     >
                 </form>
                @endif

                    <div class="mt-4 d-flex gap-2 flex-wrap">
                        <a href="{{ route('user.katalog-buku') }}"
                           class="btn-custom btn-custom-secondary">
                            Kembali ke Katalog
                        </a>

                        @if ($buku->stok > 0)
                            <button type="submit" form="form-keranjang"
                                    class="btn-custom btn-custom-primary">
                                <i class="bi bi-cart-plus"></i>
                                Tambah ke Keranjang
                            </button>
                        @else
                            <button class="btn-custom btn-custom-secondary" disabled>
                                Stok Habis
                            </button>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
