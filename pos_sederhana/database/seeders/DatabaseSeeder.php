<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create categories
        $minuman = Category::firstOrCreate(['name' => 'Minuman']);
        $makanan = Category::firstOrCreate(['name' => 'Makanan']);
        $snack   = Category::firstOrCreate(['name' => 'Snack']);

        // Update existing products with categories & barcodes (if they exist)
        Product::where('name', 'Kopi Susu Gula Aren')->update(['category_id' => $minuman->id, 'barcode' => '8991001001']);
        Product::where('name', 'Americano')->update(['category_id' => $minuman->id, 'barcode' => '8991001002']);
        Product::where('name', 'Roti Bakar Coklat')->update(['category_id' => $snack->id, 'barcode' => '8991002001']);
        Product::where('name', 'Nasi Goreng Spesial')->update(['category_id' => $makanan->id, 'barcode' => '8991003001']);

        // Add new products if they don't exist
        Product::firstOrCreate(['name' => 'Es Teh Manis'], [
            'barcode' => '8991001003',
            'price' => 8000,
            'stock' => 200,
            'description' => 'Teh manis segar dingin',
            'category_id' => $minuman->id,
        ]);

        Product::firstOrCreate(['name' => 'Mie Goreng Telur'], [
            'barcode' => '8991003002',
            'price' => 18000,
            'stock' => 30,
            'description' => 'Mie goreng dengan telur ceplok',
            'category_id' => $makanan->id,
        ]);

        Product::firstOrCreate(['name' => 'Keripik Singkong'], [
            'barcode' => '8991002002',
            'price' => 12000,
            'stock' => 40,
            'description' => 'Keripik singkong renyah pedas',
            'category_id' => $snack->id,
        ]);
    }
}
