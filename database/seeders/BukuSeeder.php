<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        $rose = Kategori::firstOrCreate([
            'nama_kategori' => 'Rose Bouquet'
        ]);

        $tulip = Kategori::firstOrCreate([
            'nama_kategori' => 'Tulip Bouquet'
        ]);

        $lily = Kategori::firstOrCreate([
            'nama_kategori' => 'Lily Bouquet'
        ]);

        Buku::firstOrCreate(
            ['judul' => 'Sweet Rose Bouquet'],
            [
                'kategori_id' => $rose->id,
                'deskripsi' => 'Rangkaian bunga mawar cantik untuk orang tersayang.',
                'harga' => 150000,
                'penulis' => '-',
                'penerbit' => '-',
                'tahun_terbit' => date('Y'),
                'stok' => 10,
                'cover' => null,
            ]
        );

        Buku::firstOrCreate(
            ['judul' => 'Lovely Tulip Bouquet'],
            [
                'kategori_id' => $tulip->id,
                'deskripsi' => 'Buket bunga tulip dengan tampilan elegan dan menawan.',
                'harga' => 175000,
                'penulis' => '-',
                'penerbit' => '-',
                'tahun_terbit' => date('Y'),
                'stok' => 8,
                'cover' => null,
            ]
        );

        Buku::firstOrCreate(
            ['judul' => 'White Lily Bouquet'],
            [
                'kategori_id' => $lily->id,
                'deskripsi' => 'Rangkaian bunga lily putih yang anggun dan berkesan.',
                'harga' => 200000,
                'penulis' => '-',
                'penerbit' => '-',
                'tahun_terbit' => date('Y'),
                'stok' => 5,
                'cover' => null,
            ]
        );

        // Membuat 12 data tambahan jika belum tersedia.
        if (Buku::count() < 15) {
            Buku::factory()->count(15 - Buku::count())->create();
        }
    }
}
