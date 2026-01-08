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
        // Create a regular user. The 'usertype' column will default to 'user'.
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Create an admin user, explicitly setting the 'usertype'.
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'usertype' => 'admin', // Corrected from 'role' to 'usertype'
        ]);
    }
}
