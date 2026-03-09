<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Director
        User::create([
            'name' => 'Director User',
            'email' => 'director@adooks.com',
            'password' => Hash::make('password'),
            'role' => 'director',
        ]);

        // Create Admin
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@adooks.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create Reader
        User::create([
            'name' => 'Reader User',
            'email' => 'reader@adooks.com',
            'password' => Hash::make('password'),
            'role' => 'reader',
        ]);
    }
}
