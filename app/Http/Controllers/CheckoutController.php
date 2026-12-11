<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    // Menampilkan halaman checkout
    public function index()
    {
        $keranjang = session()->get('keranjang', []);

        if (count($keranjang) == 0) {
            return redirect()->route('keranjang.index')
                ->with('error', 'Keranjang belanja masih kosong.');
        }

        $total = 0;

        foreach ($keranjang as $item) {
            $total += $item['harga'] * $item['jumlah'];
        }

        return view('user.checkout.index', compact('keranjang', 'total'));
    }

    // Memproses checkout COD
    public function proses(Request $request)
    {
        $request->validate([
            'nama_penerima' => 'required|string|max:150',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string',
        ]);

        $keranjang = session()->get('keranjang', []);

        if (count($keranjang) == 0) {
            return redirect()->route('keranjang.index')
                ->with('error', 'Keranjang belanja masih kosong.');
        }

        $transaksi = DB::transaction(function () use ($request, $keranjang) {

            $daftarProduk = [];
            $totalHarga = 0;

            foreach ($keranjang as $item) {
                $buku = Buku::whereKey($item['id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $jumlah = (int) $item['jumlah'];

                if ($jumlah < 1 || $jumlah > $buku->stok) {
                    throw ValidationException::withMessages([
                        'stok' => 'Stok produk ' . $buku->judul . ' tidak mencukupi.',
                    ]);
                }

                $subtotal = $buku->harga * $jumlah;
                $totalHarga += $subtotal;

                $daftarProduk[] = [
                    'buku' => $buku,
                    'jumlah' => $jumlah,
                    'subtotal' => $subtotal,
                ];
            }

            $transaksi = Transaksi::create([
                'user_id' => auth()->id(),
                'nama_penerima' => $request->nama_penerima,
                'no_hp' => $request->no_hp,
                'alamat' => $request->alamat,
                'total_harga' => $totalHarga,
                'metode_pembayaran' => 'COD',
                'status' => 'Menunggu Konfirmasi',
            ]);

            foreach ($daftarProduk as $produk) {
                $transaksi->detailTransaksi()->create([
                    'buku_id' => $produk['buku']->id,
                    'nama_produk' => $produk['buku']->judul,
                    'harga' => $produk['buku']->harga,
                    'jumlah' => $produk['jumlah'],
                    'subtotal' => $produk['subtotal'],
                ]);

                $produk['buku']->decrement('stok', $produk['jumlah']);
            }

            return $transaksi;
        });

        session()->forget('keranjang');

        return redirect()->route('user.beranda')
            ->with('success', 'Pesanan berhasil dibuat. Pembayaran dilakukan secara COD.');
    }
}
