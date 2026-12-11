<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Kategori;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProduk = Buku::count();
        $produkTersedia = Buku::where('stok', '>', 0)->count();
        $produkHabis = Buku::where('stok', 0)->count();
        $totalKategori = Kategori::count();

        return view('admin.dashboard', compact(
            'totalProduk',
            'produkTersedia',
            'produkHabis',
            'totalKategori'
        ));
    }
}
