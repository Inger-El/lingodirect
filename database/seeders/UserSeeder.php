<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Seed Administrator
        User::create([
            'name' => 'LingoDirect Admin',
            'email' => 'admin@lingodirect.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Seed Student
        User::create([
            'name' => 'Budi Santoso',
            'email' => 'student@lingodirect.com',
            'password' => Hash::make('password'),
            'role' => 'student',
        ]);
    }
}
