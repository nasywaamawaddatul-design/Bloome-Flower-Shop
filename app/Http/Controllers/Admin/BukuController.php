<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;
use App\Models\DetailTransaksi;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->keyword;

        $buku = Buku::with('kategori')
            ->when($keyword, function ($query) use ($keyword) {
                $query->where(function ($q) use ($keyword) {
                   $q->where('judul', 'like', "%{$keyword}%")
                    ->orWhere('deskripsi', 'like', "%{$keyword}%");
                });
            })
            ->orderBy('judul')
            ->paginate(10)
            ->withQueryString();

        return view('admin.data-buku', compact('buku', 'keyword'));
    }

    public function create()
    {
        $kategori = Kategori::orderBy('nama_kategori')->get();
        $buku = new Buku();

        return view('admin.buku.create', compact('kategori', 'buku'));
    }

   public function store(Request $request)
{
    $data = $this->validasi($request);
    $data['penulis'] = '-';
    $data['penerbit'] = '-';
    $data['tahun_terbit'] = date('Y');

    if ($request->hasFile('cover')) {
        $data['cover'] = $request->file('cover')->store('cover', 'public');
    }

    Buku::create($data);

    return redirect()->route('admin.buku.index')
        ->with('success', 'Produk berhasil ditambahkan.');
}
    public function show(Buku $buku)
    {
        $buku->load('kategori');

        return view('admin.buku.show', compact('buku'));
    }

    public function edit(Buku $buku)
    {
        $kategori = Kategori::orderBy('nama_kategori')->get();

        return view('admin.buku.edit', compact('kategori', 'buku'));
    }

   public function update(Request $request, Buku $buku)
{
    $data = $this->validasi($request);
    $data['penulis'] = '-';
    $data['penerbit'] = '-';
    $data['tahun_terbit'] = date('Y');

    if ($request->hasFile('cover')) {
        if ($buku->cover) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($buku->cover);
        }

        $data['cover'] = $request->file('cover')->store('cover', 'public');
    }

    $buku->update($data);

    return redirect()->route('admin.buku.index')
        ->with('success', 'Produk berhasil diperbarui.');
}

    public function destroy(Buku $buku)
{
    if (DetailTransaksi::where('buku_id', $buku->id)->exists()) {
        return redirect()->route('admin.buku.index')
            ->with('error', 'Produk tidak dapat dihapus karena sudah tercatat dalam pesanan.');
    }

    if ($buku->cover) {
        \Illuminate\Support\Facades\Storage::disk('public')->delete($buku->cover);
    }

    $buku->delete();

    return redirect()->route('admin.buku.index')
        ->with('success', 'Produk berhasil dihapus.');
}

   
private function validasi(Request $request): array
{
    return $request->validate([
        'kategori_id' => 'required|exists:kategori,id',
        'judul' => 'required|string|max:150',
        'deskripsi' => 'nullable|string',
        'harga' => 'required|integer|min:0',
        'stok' => 'required|integer|min:0',
        'cover' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ], [
        'required' => ':attribute wajib diisi.',
        'string' => ':attribute harus berupa teks.',
        'integer' => ':attribute harus berupa angka bulat.',
        'max' => ':attribute melebihi batas yang diizinkan.',
        'min' => ':attribute kurang dari batas yang diizinkan.',
        'exists' => 'Kategori yang dipilih tidak valid.',
    ], [
        'kategori_id' => 'Kategori bunga',
        'judul' => 'Nama produk',
        'deskripsi' => 'Deskripsi produk',
        'harga' => 'Harga',
        'stok' => 'Stok',
    ]);
}

}
