<?php

namespace Database\Factories;

use App\Models\Kategori;
use Illuminate\Database\Eloquent\Factories\Factory;

class BukuFactory extends Factory
{
    public function definition(): array
    {
        $namaBunga = fake()->randomElement([
            'Rose Bouquet',
            'Tulip Bouquet',
            'Lily Bouquet',
            'Sunflower Bouquet',
            'Flower Box',
        ]);

        return [
            'kategori_id' => Kategori::where('nama_kategori', $namaBunga)->value('id'),
            'judul' => fake()->randomElement([
                'Sweet', 'Lovely', 'Beautiful', 'Elegant', 'Pretty'
            ]) . ' ' . $namaBunga,
            'deskripsi' => 'Rangkaian bunga cantik untuk menemani momen spesialmu.',
            'harga' => fake()->numberBetween(50000, 300000),
            'penulis' => '-',
            'penerbit' => '-',
            'tahun_terbit' => date('Y'),
            'stok' => fake()->numberBetween(1, 15),
            'cover' => null,
        ];
    }
}
