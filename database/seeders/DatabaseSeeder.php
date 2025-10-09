<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Data 'Test User'
        \App\Models\User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Data user Dini
        \App\Models\User::factory()->create([
            'name' => 'Dini',
            'email' => 'diniii101204@gmail.com',
            'password' => Hash::make('admin'), // Ganti 'admin' dengan password Anda
        ]);
}
}