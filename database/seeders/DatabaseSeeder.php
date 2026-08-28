<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin Bawang Goreng',
            'email' => 'admin@bawanggoreng.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'joined_at' => now(),
        ]);

        // Pelanggan contoh
        $customers = [
            ['Budi Santoso', 'budi.santoso@example.com'],
            ['Siti Aminah', 'siti.aminah@example.com'],
            ['Ahmad Fauzi', 'ahmad.fauzi@example.com'],
            ['Dewi Lestari', 'dewi.lestari@example.com'],
        ];

        foreach ($customers as [$name, $email]) {
            User::create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make('password'),
                'role' => 'customer',
                'is_premium' => rand(0, 1),
                'joined_at' => Carbon::now()->subDays(rand(1, 365)),
            ]);
        }

        // Produk
        $products = [
            [
                'name' => 'Bawang Goreng Premium - 150gr Top Seller',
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

        // Order dan OrderItem contoh
        $users = User::where('role', 'customer')->get();
        $productIds = Product::pluck('id')->toArray();

        foreach ($users as $user) {
            for ($i = 1; $i <= rand(1, 3); $i++) {
                $order = Order::create([
                    'user_id' => $user->id,
                    'order_number' => '#ORD-2024-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT),
                    'order_date' => Carbon::now()->subDays(rand(1, 30)),
                    'total' => 0,
                    'status' => collect(['menunggu_pembayaran', 'diproses', 'dikirim', 'selesai'])->random(),
                    'shipping_address' => 'Jl. Contoh No. ' . rand(1, 100),
                ]);

                $total = 0;
                for ($j = 1; $j <= rand(1, 3); $j++) {
                    $product = Product::find($productIds[array_rand($productIds)]);
                    $qty = rand(1, 3);
                    $subtotal = $product->price * $qty;
                    $total += $subtotal;

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'quantity' => $qty,
                        'price' => $product->price,
                        'subtotal' => $subtotal,
                    ]);
                }
                $order->update(['total' => $total]);
            }
        }
    }
}