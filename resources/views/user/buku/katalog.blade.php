@extends('layout.user')

@section('title', 'Katalog Bunga')

@section('content')
    <section class="section-padding">
    <div class="container">
        <div class="section-title text-center">
           <h2>Katalog Bunga</h2>
            <p>Temukan rangkaian bunga cantik untuk setiap momen spesialmu.</p>
        </div>
    </div>
</section>
   <div class="container pb-5">
    <div class="row g-4">
        @forelse ($buku as $item)
            <div class="col-md-4 col-lg-3">
            <div class="table-card-custom h-100 text-start"
                 style="border-radius: 20px; overflow: hidden;
                  box-shadow: 0 5px 20px rgba(180, 117, 160, 0.12);
                 border: 1px solid #F5E4EF;
                 padding: 18px;">
                    @if ($item->cover)
                        <img
                            src="{{ asset('storage/' . $item->cover) }}"
                            alt="{{ $item->judul }}"
                            class="img-fluid rounded mb-3"
                            style="width: 100%; height: 220px; object-fit: contain; background-color: #FFF8FC;"
                        >
                    @else
                        <div class="bg-light rounded mb-3 d-flex align-items-center justify-content-center"
                             style="height: 220px;">
                           <span class="text-muted">Foto bunga belum tersedia</span>
                        </div>
                    @endif

                    <h5>{{ $item->judul }}</h5>

                    <p class="text-muted mb-2"
                        style="font-size: 13px; min-height: 60px;">
                          {{ Str::limit($item->deskripsi, 85) }}
                    </p>

                    <h5 class="fw-bold mb-3" style="color: #B875A0; font-size: 20px;">
                     Rp {{ number_format($item->harga, 0, ',', '.') }}
                    </h5>

                    <p class="mb-1">
                     Kategori: {{ $item->kategori->nama_kategori }}
                    </p>

                    <p class="mb-0">
                      Stok: {{ $item->stok }}
                      <div class="mt-3">
                         <a href="{{ route('user.produk.show', $item->id) }}"
                          class="btn w-100 text-white fw-semibold"
                            style="background-color: #B875A0; border-radius: 25px; padding: 10px;">
                             Lihat Detail ♡
                        </a>
                    </div>
                        </p>
                </div>
            </div>
        @empty
            <div class="col-12">
                <p class="text-muted">Belum ada produk bunga yang tersedia.</p>
            </div>
               @endforelse
    </div>
</div>
@endsection