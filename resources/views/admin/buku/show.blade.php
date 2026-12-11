@extends('layout.admin')

@section('title', 'Detail Produk')
@section('subtitle', 'Informasi detail produk bunga')

@section('content')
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

                <p>
                    <strong>Harga:</strong>
                    Rp {{ number_format($buku->harga, 0, ',', '.') }}
                </p>

                <p>
                    <strong>Stok:</strong>
                    {{ $buku->stok }}
                </p>

                @if ($buku->stok > 0)
                    <span class="badge-table success">Tersedia</span>
                @else
                    <span class="badge-table failed">Habis</span>
                @endif

               <div class="mt-4">
                  <a href="{{ route('admin.buku.index') }}"
                    class="btn-custom btn-custom-secondary">
                     Kembali ke Data Produk
                  </a>
                </div>

            </div>
        </div>
    </div>
@endsection
