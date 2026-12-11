
<div class="row g-3 mb-4">

    <div class="col-md-6">
        <label for="judul" class="form-label">Nama Produk</label>
        <input type="text" id="judul" name="judul"
            value="{{ old('judul', $buku->judul) }}"
            class="form-control @error('judul') is-invalid @enderror">

        @error('judul')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="kategori_id" class="form-label">Kategori Bunga</label>
        <select id="kategori_id" name="kategori_id"
            class="form-select @error('kategori_id') is-invalid @enderror">

            <option value="">-- Pilih kategori --</option>

            @foreach ($kategori as $item)
                <option value="{{ $item->id }}"
                    @selected(old('kategori_id', $buku->kategori_id) == $item->id)>
                    {{ $item->nama_kategori }}
                </option>
            @endforeach

        </select>

        @error('kategori_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="deskripsi" class="form-label">Deskripsi Produk</label>
        <textarea id="deskripsi" name="deskripsi" rows="4"
            class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $buku->deskripsi) }}</textarea>

        @error('deskripsi')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="harga" class="form-label">Harga (Rp)</label>
        <input type="number" id="harga" name="harga" min="0"
            value="{{ old('harga', $buku->harga) }}"
            class="form-control @error('harga') is-invalid @enderror">

        @error('harga')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="stok" class="form-label">Stok</label>
        <input type="number" id="stok" name="stok" min="0"
            value="{{ old('stok', $buku->stok) }}"
            class="form-control @error('stok') is-invalid @enderror">

        @error('stok')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="cover" class="form-label">Foto Produk</label>
        <input type="file" id="cover" name="cover"
            accept=".jpg,.jpeg,.png"
            class="form-control @error('cover') is-invalid @enderror">

        @error('cover')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        @if ($buku->cover)
            <div class="mt-2">
                <p class="mb-1">Foto saat ini:</p>
                <img
                    src="{{ asset('storage/' . $buku->cover) }}"
                    alt="Foto Produk"
                    width="120"
                    class="img-thumbnail"
                >
            </div>
        @endif
    </div>

</div>
