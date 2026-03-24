<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. La Dueña (Tú)
        User::create([
            'name' => 'Natasha Gainza',
            'email' => 'admin@boutique.com',
            'password' => Hash::make('admin123'), 
            'role' => 'duena',
        ]);

        // 2. El Contador
        User::create([
            'name' => 'Sr. Contador',
            'email' => 'contador@boutique.com',
            'password' => Hash::make('conta123'),
            'role' => 'contador',
        ]);
    }
}