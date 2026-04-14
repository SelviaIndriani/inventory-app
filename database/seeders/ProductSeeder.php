<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['name' => 'Laptop ASUS VivoBook', 'category' => 'Elektronik', 'stock' => 15, 'price' => 8500000],
            ['name' => 'Mouse Wireless Logitech', 'category' => 'Elektronik', 'stock' => 50, 'price' => 250000],
            ['name' => 'Keyboard Mechanical', 'category' => 'Elektronik', 'stock' => 30, 'price' => 750000],
            ['name' => 'Meja Kerja Minimalis', 'category' => 'Furnitur', 'stock' => 8, 'price' => 1200000],
            ['name' => 'Kursi Ergonomis', 'category' => 'Furnitur', 'stock' => 12, 'price' => 2300000],
            ['name' => 'Buku Laravel 10', 'category' => 'Buku', 'stock' => 25, 'price' => 185000],
            ['name' => 'Headset Gaming', 'category' => 'Elektronik', 'stock' => 20, 'price' => 450000],
            ['name' => 'Monitor 24 inch', 'category' => 'Elektronik', 'stock' => 10, 'price' => 3200000],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
