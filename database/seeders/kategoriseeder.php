<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $daftarKategori = [
            'Rose Bouquet',
            'Tulip Bouquet',
            'Lily Bouquet',
            'Sunflower Bouquet',
            'Flower Box',
        ];

        foreach ($daftarKategori as $nama) {
            Kategori::firstOrCreate([
                'nama_kategori' => $nama
            ]);
        }
    }
}
