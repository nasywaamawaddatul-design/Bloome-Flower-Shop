
@extends('layout.admin')

@section('title', 'Data Produk')
@section('subtitle', 'Data produk bunga Bloomé Flower Shop')

@section('content')

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="table-card-custom">

    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">

        <form action="{{ route('admin.buku.index') }}" method="GET"
              class="d-flex gap-2">
            <input type="text"
                   name="keyword"
                   class="form-control"
                   placeholder="Cari nama produk..."
                   value="{{ $keyword ?? '' }}">

            <button type="submit" class="btn-custom btn-custom-primary">
                <i class="bi bi-search"></i> Cari
            </button>
        </form>

        <a href="{{ route('admin.buku.create') }}" class="btn-custom btn-custom-primary">
            <i class="bi bi-plus-lg"></i> Tambah Produk
        </a>

    </div>

    <div class="table-responsive">
        <table class="table-custom">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Produk</th>
                    <th>Kategori Bunga</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($buku as $item)
                    <tr>
                        <td>{{ $buku->firstItem() + $loop->index }}</td>
                        <td class="table-product-name">{{ $item->judul }}</td>
                        <td>{{ $item->kategori->nama_kategori }}</td>
                        <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                        <td>{{ $item->stok }}</td>

                        <td>
                            @if ($item->stok > 0)
                                <span class="badge-table success">Tersedia</span>
                            @else
                                <span class="badge-table failed">Habis</span>
                            @endif
                        </td>

                        <td>
                            <div class="d-flex justify-content-center gap-2 flex-wrap">

                                <a href="{{ route('admin.buku.show', $item->id) }}"
                                   class="btn-custom btn-custom-primary btn-custom-sm">
                                    <i class="bi bi-eye"></i> Detail
                                </a>

                                <a href="{{ route('admin.buku.edit', $item->id) }}"
                                   class="btn-custom btn-custom-warning btn-custom-sm">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>

                                <form action="{{ route('admin.buku.destroy', $item->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn-custom btn-custom-danger btn-custom-sm">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">Belum ada produk bunga.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $buku->links() }}
    </div>

</div>

@endsection
