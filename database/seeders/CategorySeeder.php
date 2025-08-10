<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Category::create(['name' => 'Elektronik']);
        Category::create(['name' => 'Fashion']);
        Category::create(['name' => 'Makanan']);
        Category::create(['name' => 'Otomotif']);
    }
}