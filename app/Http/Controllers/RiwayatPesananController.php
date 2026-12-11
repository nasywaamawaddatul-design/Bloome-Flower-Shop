<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;

class RiwayatPesananController extends Controller
{
    public function index()
    {
        $transaksi = Transaksi::with('detailTransaksi')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

               return view('user.riwayat-pesanan.index', compact('transaksi'));
    }

    public function show($id)
    {
        $transaksi = Transaksi::with('detailTransaksi')
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        return view('user.riwayat-pesanan.show', compact('transaksi'));
    }
}