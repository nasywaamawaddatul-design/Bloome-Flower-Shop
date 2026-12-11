<?php

namespace App\Http\Controllers;

use App\Models\Buku;

class HomeController extends Controller
{
    public function beranda()
    {
        return view('user.home');
    }

    public function katalogBuku()
    {
        // Buku terbaru tampil paling atas
        $buku = Buku::with('kategori')->whereNotNull('cover')->latest()->get();

        return view('user.buku.katalog', compact('buku'));
    }

    public function detailBuku(Buku $buku)
{
    $buku->load('kategori');

    return view('user.buku.show', compact('buku'));
}
}
