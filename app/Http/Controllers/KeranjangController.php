<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;


class KeranjangController extends Controller
{
    // Menambahkan produk ke keranjang
    public function tambah(Request $request, Buku $buku)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1',
        ]);

        $jumlah = $request->jumlah;

        if ($jumlah > $buku->stok) {
            return back()->with('error', 'Jumlah melebihi stok yang tersedia.');
        }

        $keranjang = session()->get('keranjang', []);

        $jumlahLama = $keranjang[$buku->id]['jumlah'] ?? 0;

        if (($jumlahLama + $jumlah) > $buku->stok) {
            return back()->with('error', 'Jumlah melebihi stok yang tersedia.');
        }

        $keranjang[$buku->id] = [
            'id' => $buku->id,
            'nama' => $buku->judul,
            'harga' => $buku->harga,
            'foto' => $buku->cover,
            'jumlah' => $jumlahLama + $jumlah,
        ];

        session()->put('keranjang', $keranjang);

        return redirect()->route('keranjang.index')
            ->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    // Menampilkan keranjang
    public function index()
    {
        $keranjang = session()->get('keranjang', []);

        return view('user.keranjang.index', compact('keranjang'));
    }

    // Menghapus produk dari keranjang
    public function hapus($id)
    {
        $keranjang = session()->get('keranjang', []);

        unset($keranjang[$id]);

        session()->put('keranjang', $keranjang);

        return back()->with('success', 'Produk berhasil dihapus dari keranjang.');
    }
}
