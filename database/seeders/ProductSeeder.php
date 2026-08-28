<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Bawang Goreng Premium - 150gr',
                'variant' => '150gr',
                'price' => 25000,
                'stock' => 124,
                'sold' => 850,
                'image' => 'images/150gr.jpg',
                'description' => 'Kemasan praktis, cocok untuk kebutuhan sehari-hari.',
            ],
            [
                'name' => 'Bawang Goreng Premium - 250gr',
                'variant' => '250gr',
                'price' => 40000,
                'stock' => 85,
                'sold' => 420,
                'image' => 'images/250gr.jpg',
                'description' => 'Pilihan favorit untuk stok bumbu dapur.',
            ],
            [
                'name' => 'Bawang Goreng Premium - 500gr',
                'variant' => '500gr',
                'price' => 75000,
                'stock' => 12,
                'sold' => 215,
                'image' => 'images/500gr.jpg',
                'description' => 'Ukuran besar untuk pecinta bawang goreng.',
            ],
        ];

        foreach ($products as $p) {
            Product::create($p);
        }
    }
}