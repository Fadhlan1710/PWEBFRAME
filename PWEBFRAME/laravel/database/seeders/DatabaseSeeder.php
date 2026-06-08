<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Mendaftarkan seeder kategori agar otomatis terisi ke database
        $this->call([
            CategorySeeder::class,
        ]);

        // 2. Dimatikan agar tidak memicu eror "Duplicate Entry" saat db:seed dijalankan ulang
        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}