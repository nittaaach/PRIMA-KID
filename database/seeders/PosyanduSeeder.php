<?php

namespace Database\Seeders;

use App\Models\Posyandu;
use Illuminate\Database\Seeder;

class PosyanduSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Posyandu::create([
            'name' => 'Posyandu Mawar 1',
            'kelurahan' => 'Keb Melati',
            'kecamatan' => 'Tanah Abang',
            'address' => 'Jl. Kebon Melati No. 10, Jakarta Pusat',
            'total_points' => 250,
            'level' => 'Tumbuh',
        ]);

        Posyandu::create([
            'name' => 'Posyandu Anggrek 2',
            'kelurahan' => 'Bendungan Hilir',
            'kecamatan' => 'Tanah Abang',
            'address' => 'Jl. Bendungan Hilir Raya No. 25, Jakarta Pusat',
            'total_points' => 500,
            'level' => 'Prima',
        ]);

        Posyandu::create([
            'name' => 'Posyandu Tulip 3',
            'kelurahan' => 'Petamburan',
            'kecamatan' => 'Tanah Abang',
            'address' => 'Jl. Petamburan V No. 8, Jakarta Pusat',
            'total_points' => 100,
            'level' => 'Aktif',
        ]);
    }
}
