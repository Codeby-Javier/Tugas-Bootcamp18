<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Product::create(['name' => 'Laptop', 'category_id' => 1, 'clicks' => 150]);
        Product::create(['name' => 'Smartphone', 'category_id' => 1, 'clicks' => 200]);
        Product::create(['name' => 'Jam Tangan', 'category_id' => 2, 'clicks' => 75]);
        Product::create(['name' => 'Jaket Kulit', 'category_id' => 2, 'clicks' => 90]);
        Product::create(['name' => 'Sate Ayam', 'category_id' => 3, 'clicks' => 120]);
        Product::create(['name' => 'Mobil', 'category_id' => 4, 'clicks' => 50]);
    }
}