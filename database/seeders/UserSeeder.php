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
        // Admin user
        User::create([
            'name' => 'Admin PRIMA-KID',
            'email' => 'admin@prima-kid.id',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'phone' => '081234567890',
        ]);

        // Kader users
        User::create([
            'name' => 'Siti Nurhaliza',
            'email' => 'kader1@prima-kid.id',
            'password' => Hash::make('password123'),
            'role' => 'kader',
            'phone' => '081234567891',
            'posyandu_id' => 1, // Posyandu Mawar 1
        ]);

        User::create([
            'name' => 'Budi Santoso',
            'email' => 'kader2@prima-kid.id',
            'password' => Hash::make('password123'),
            'role' => 'kader',
            'phone' => '081234567892',
            'posyandu_id' => 2, // Posyandu Anggrek 2
        ]);

        // Parent users
        User::create([
            'name' => 'Ibu Rina Wijaya',
            'email' => 'ortu1@prima-kid.id',
            'password' => Hash::make('password123'),
            'role' => 'ortu',
            'phone' => '081234567893',
            'posyandu_id' => 1,
        ]);

        User::create([
            'name' => 'Ibu Dewi Lestari',
            'email' => 'ortu2@prima-kid.id',
            'password' => Hash::make('password123'),
            'role' => 'ortu',
            'phone' => '081234567894',
            'posyandu_id' => 2,
        ]);

        User::create([
            'name' => 'Bapak Ahmad Hidayat',
            'email' => 'ortu3@prima-kid.id',
            'password' => Hash::make('password123'),
            'role' => 'ortu',
            'phone' => '081234567895',
            'posyandu_id' => 1,
        ]);
    }
}
