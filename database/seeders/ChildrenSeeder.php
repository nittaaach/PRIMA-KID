<?php

namespace Database\Seeders;

use App\Models\Child;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class ChildrenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $children = [
            // === Anak-anak Ibu Rina Wijaya (user_id: 4, Posyandu Mawar 1) ===
            [
                'user_id' => 4,
                'posyandu_id' => 1,
                'name' => 'Arya Wijaya',
                'nik' => '3171011201260001',
                'date_of_birth' => Carbon::now()->subMonths(8),
                'place_of_birth' => 'Jakarta',
                'gender' => 'L',
                'birth_weight' => 3.25,
                'birth_length' => 50.0,
                'birth_head_circumference' => 34.5,
                'blood_type' => 'A',
            ],
            [
                'user_id' => 4,
                'posyandu_id' => 1,
                'name' => 'Zahra Wijaya',
                'nik' => '3171011201260002',
                'date_of_birth' => Carbon::now()->subMonths(30),
                'place_of_birth' => 'Jakarta',
                'gender' => 'P',
                'birth_weight' => 3.10,
                'birth_length' => 48.5,
                'birth_head_circumference' => 33.0,
                'blood_type' => 'O',
            ],

            // === Anak-anak Ibu Dewi Lestari (user_id: 5, Posyandu Anggrek 2) ===
            [
                'user_id' => 5,
                'posyandu_id' => 2,
                'name' => 'Raka Putra Lestari',
                'nik' => '3171011201260003',
                'date_of_birth' => Carbon::now()->subMonths(4),
                'place_of_birth' => 'Tangerang',
                'gender' => 'L',
                'birth_weight' => 3.50,
                'birth_length' => 51.0,
                'birth_head_circumference' => 35.0,
                'blood_type' => 'B',
            ],
            [
                'user_id' => 5,
                'posyandu_id' => 2,
                'name' => 'Naila Putri Lestari',
                'nik' => '3171011201260004',
                'date_of_birth' => Carbon::now()->subMonths(18),
                'place_of_birth' => 'Tangerang',
                'gender' => 'P',
                'birth_weight' => 2.95,
                'birth_length' => 47.5,
                'birth_head_circumference' => 33.0,
                'blood_type' => 'AB',
            ],

            // === Anak Bapak Ahmad Hidayat (user_id: 6, Posyandu Mawar 1) ===
            [
                'user_id' => 6,
                'posyandu_id' => 1,
                'name' => 'Farhan Hidayat',
                'nik' => '3171011201260005',
                'date_of_birth' => Carbon::now()->subMonths(14),
                'place_of_birth' => 'Bekasi',
                'gender' => 'L',
                'birth_weight' => 3.40,
                'birth_length' => 50.5,
                'birth_head_circumference' => 34.0,
                'blood_type' => 'O',
            ],
            [
                'user_id' => 6,
                'posyandu_id' => 1,
                'name' => 'Aisyah Hidayat',
                'nik' => '3171011201260006',
                'date_of_birth' => Carbon::now()->subMonths(42),
                'place_of_birth' => 'Bekasi',
                'gender' => 'P',
                'birth_weight' => 3.15,
                'birth_length' => 49.0,
                'birth_head_circumference' => 33.5,
                'blood_type' => 'A',
            ],

            // === Anak tambahan di Posyandu Anggrek 2 (tanpa akun ortu) ===
            [
                'user_id' => null,
                'posyandu_id' => 2,
                'name' => 'Dimas Prasetyo',
                'nik' => '3171011201260007',
                'date_of_birth' => Carbon::now()->subMonths(6),
                'place_of_birth' => 'Depok',
                'gender' => 'L',
                'birth_weight' => 3.00,
                'birth_length' => 48.0,
                'birth_head_circumference' => 33.5,
                'blood_type' => 'B',
            ],
            [
                'user_id' => null,
                'posyandu_id' => 2,
                'name' => 'Putri Amelia',
                'nik' => '3171011201260008',
                'date_of_birth' => Carbon::now()->subMonths(24),
                'place_of_birth' => 'Bogor',
                'gender' => 'P',
                'birth_weight' => 2.80,
                'birth_length' => 46.5,
                'birth_head_circumference' => 32.5,
                'blood_type' => 'O',
            ],

            // === Anak tambahan di Posyandu Tulip 3 ===
            [
                'user_id' => null,
                'posyandu_id' => 3,
                'name' => 'Rizky Ramadhan',
                'nik' => '3171011201260009',
                'date_of_birth' => Carbon::now()->subMonths(10),
                'place_of_birth' => 'Jakarta',
                'gender' => 'L',
                'birth_weight' => 3.30,
                'birth_length' => 49.5,
                'birth_head_circumference' => 34.0,
                'blood_type' => 'A',
            ],
            [
                'user_id' => null,
                'posyandu_id' => 3,
                'name' => 'Salwa Maharani',
                'nik' => '3171011201260010',
                'date_of_birth' => Carbon::now()->subMonths(36),
                'place_of_birth' => 'Jakarta',
                'gender' => 'P',
                'birth_weight' => 3.05,
                'birth_length' => 48.0,
                'birth_head_circumference' => 33.0,
                'blood_type' => 'AB',
            ],
        ];

        foreach ($children as $child) {
            Child::updateOrCreate(
                ['nik' => $child['nik']],
                $child
            );
        }

        $this->command->info('✅ 10 data anak dummy berhasil ditambahkan!');
    }
}
