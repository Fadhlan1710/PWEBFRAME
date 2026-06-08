<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // Membuat pilihan kategori default di database
        Category::create(['name' => 'Elektronik / Perangkat']);
        Category::create(['name' => 'Logistik Mentah']);
        Category::create(['name' => 'Suku Cadang']);
    }
}