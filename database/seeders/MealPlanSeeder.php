<?php

namespace Database\Seeders;

use App\Models\MealPlan;
use Illuminate\Database\Seeder;

class MealPlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $mealPlans = [
            // ===== 6-8 Bulan (Puree) =====
            [
                'name' => 'Puree Labu Kuning',
                'description' => 'Puree lembut dari labu kuning yang kaya beta-karoten, vitamin A, dan serat. Cocok untuk MPASI pertama bayi.',
                'age_group' => '6-8',
                'ingredients' => [
                    ['name' => 'Labu kuning', 'qty' => '100', 'unit' => 'gram', 'price' => 1500],
                    ['name' => 'ASI/sufor', 'qty' => '30', 'unit' => 'ml', 'price' => 0],
                    ['name' => 'Unsalted butter', 'qty' => '5', 'unit' => 'gram', 'price' => 500],
                ],
                'estimated_cost' => 2000,
                'calories' => 65,
                'protein' => 1.2,
                'fat' => 3.5,
                'carbs' => 8.0,
                'preparation_steps' => "Kupas dan potong labu kuning kecil-kecil\nKukus labu hingga empuk (±15 menit)\nBlender labu kukus dengan ASI/sufor\nTambahkan unsalted butter, aduk rata\nSajikan hangat",
                'portion_guide' => '2-3 sendok makan',
                'uses_local_ingredients' => true,
            ],
            [
                'name' => 'Puree Pisang Alpukat',
                'description' => 'Kombinasi pisang dan alpukat yang kaya lemak sehat, kalium, dan energi. Tidak perlu dimasak!',
                'age_group' => '6-8',
                'ingredients' => [
                    ['name' => 'Pisang ambon', 'qty' => '1', 'unit' => 'buah', 'price' => 2000],
                    ['name' => 'Alpukat matang', 'qty' => '50', 'unit' => 'gram', 'price' => 2500],
                    ['name' => 'ASI/sufor', 'qty' => '20', 'unit' => 'ml', 'price' => 0],
                ],
                'estimated_cost' => 4500,
                'calories' => 120,
                'protein' => 1.5,
                'fat' => 7.0,
                'carbs' => 15.0,
                'preparation_steps' => "Kupas pisang dan alpukat\nLumatkan dengan garpu hingga halus\nTambahkan ASI/sufor untuk mengencerkan\nAduk hingga rata dan lembut\nSajikan langsung (tidak perlu dimasak)",
                'portion_guide' => '2-3 sendok makan',
                'uses_local_ingredients' => true,
            ],
            [
                'name' => 'Bubur Beras Merah Wortel',
                'description' => 'Bubur beras merah dengan wortel yang kaya zat besi dan vitamin A. Ideal untuk memenuhi kebutuhan nutrisi bayi.',
                'age_group' => '6-8',
                'ingredients' => [
                    ['name' => 'Beras merah', 'qty' => '30', 'unit' => 'gram', 'price' => 1000],
                    ['name' => 'Wortel', 'qty' => '50', 'unit' => 'gram', 'price' => 1000],
                    ['name' => 'Kaldu ayam', 'qty' => '100', 'unit' => 'ml', 'price' => 1500],
                    ['name' => 'Minyak zaitun', 'qty' => '5', 'unit' => 'ml', 'price' => 500],
                ],
                'estimated_cost' => 4000,
                'calories' => 95,
                'protein' => 2.8,
                'fat' => 4.0,
                'carbs' => 12.5,
                'preparation_steps' => "Rendam beras merah selama 2 jam\nMasak beras merah dengan kaldu ayam hingga lembek\nParut wortel halus, kukus sampai empuk\nCampurkan wortel ke bubur beras merah\nBlender hingga halus\nTambahkan minyak zaitun\nSajikan hangat",
                'portion_guide' => '2-3 sendok makan',
                'uses_local_ingredients' => true,
            ],

            // ===== 9-11 Bulan (Cincang Halus) =====
            [
                'name' => 'Nasi Tim Ayam Bayam',
                'description' => 'Nasi tim lembut dengan ayam cincang dan bayam. Kaya protein, zat besi, dan serat untuk tumbuh kembang optimal.',
                'age_group' => '9-11',
                'ingredients' => [
                    ['name' => 'Nasi', 'qty' => '4', 'unit' => 'sdm', 'price' => 500],
                    ['name' => 'Dada ayam', 'qty' => '30', 'unit' => 'gram', 'price' => 2500],
                    ['name' => 'Bayam', 'qty' => '30', 'unit' => 'gram', 'price' => 500],
                    ['name' => 'Wortel', 'qty' => '20', 'unit' => 'gram', 'price' => 500],
                    ['name' => 'Bawang putih', 'qty' => '1', 'unit' => 'siung', 'price' => 200],
                    ['name' => 'Unsalted butter', 'qty' => '5', 'unit' => 'gram', 'price' => 500],
                ],
                'estimated_cost' => 4700,
                'calories' => 165,
                'protein' => 10.5,
                'fat' => 5.0,
                'carbs' => 18.0,
                'preparation_steps' => "Rebus dada ayam, suwir dan cincang halus\nCincang bayam dan parut wortel\nTumis bawang putih dengan butter\nMasukkan ayam, wortel, masak sampai matang\nTambahkan bayam, aduk sebentar\nCampurkan dengan nasi lembek\nAduk rata dan sajikan hangat",
                'portion_guide' => '½ mangkok kecil',
                'uses_local_ingredients' => true,
            ],
            [
                'name' => 'Sup Ikan Tahu Brokoli',
                'description' => 'Sup bergizi dengan ikan, tahu, dan brokoli. Sumber protein hewani dan nabati, omega-3, serta kalsium.',
                'age_group' => '9-11',
                'ingredients' => [
                    ['name' => 'Ikan kembung', 'qty' => '30', 'unit' => 'gram', 'price' => 2000],
                    ['name' => 'Tahu putih', 'qty' => '50', 'unit' => 'gram', 'price' => 500],
                    ['name' => 'Brokoli', 'qty' => '30', 'unit' => 'gram', 'price' => 1500],
                    ['name' => 'Tomat', 'qty' => '1', 'unit' => 'buah kecil', 'price' => 500],
                    ['name' => 'Bawang merah', 'qty' => '2', 'unit' => 'siung', 'price' => 300],
                    ['name' => 'Minyak kelapa', 'qty' => '5', 'unit' => 'ml', 'price' => 200],
                ],
                'estimated_cost' => 5000,
                'calories' => 140,
                'protein' => 12.0,
                'fat' => 6.5,
                'carbs' => 8.0,
                'preparation_steps' => "Bersihkan ikan, buang duri, cincang halus\nPotong tahu kecil-kecil\nCincang brokoli kecil\nTumis bawang merah dengan minyak kelapa\nMasukkan ikan, masak hingga matang\nTambahkan air, tahu, dan tomat\nMasak hingga mendidih\nMasukkan brokoli, masak 3 menit\nSajikan dengan nasi lembek",
                'portion_guide' => '½ mangkok kecil',
                'uses_local_ingredients' => true,
            ],
            [
                'name' => 'Bubur Tempe Jagung Manis',
                'description' => 'Bubur lezat dari tempe dan jagung manis. Sumber protein nabati tinggi dengan rasa yang disukai bayi.',
                'age_group' => '9-11',
                'ingredients' => [
                    ['name' => 'Tempe', 'qty' => '50', 'unit' => 'gram', 'price' => 500],
                    ['name' => 'Jagung manis', 'qty' => '50', 'unit' => 'gram', 'price' => 1000],
                    ['name' => 'Nasi', 'qty' => '3', 'unit' => 'sdm', 'price' => 500],
                    ['name' => 'Santan encer', 'qty' => '50', 'unit' => 'ml', 'price' => 1000],
                    ['name' => 'Daun salam', 'qty' => '1', 'unit' => 'lembar', 'price' => 100],
                ],
                'estimated_cost' => 3100,
                'calories' => 180,
                'protein' => 9.0,
                'fat' => 7.5,
                'carbs' => 20.0,
                'preparation_steps' => "Kukus tempe hingga matang, haluskan\nSerut jagung manis dari tongkolnya\nMasak nasi dengan santan dan daun salam\nTambahkan tempe halus dan jagung\nMasak sambil diaduk hingga bubur mengental\nBuang daun salam\nSajikan hangat",
                'portion_guide' => '½ mangkok kecil',
                'uses_local_ingredients' => true,
            ],

            // ===== 12-24 Bulan (Makanan Keluarga) =====
            [
                'name' => 'Nasi Goreng Sayur Mini',
                'description' => 'Nasi goreng sehat tanpa MSG dengan sayuran dan telur. Menu favorit balita yang mudah dibuat sehari-hari.',
                'age_group' => '12-24',
                'ingredients' => [
                    ['name' => 'Nasi', 'qty' => '1', 'unit' => 'centong', 'price' => 1000],
                    ['name' => 'Telur ayam', 'qty' => '1', 'unit' => 'butir', 'price' => 2500],
                    ['name' => 'Wortel', 'qty' => '30', 'unit' => 'gram', 'price' => 500],
                    ['name' => 'Kacang polong', 'qty' => '20', 'unit' => 'gram', 'price' => 1000],
                    ['name' => 'Bawang putih', 'qty' => '1', 'unit' => 'siung', 'price' => 200],
                    ['name' => 'Kecap manis', 'qty' => '1', 'unit' => 'sdt', 'price' => 200],
                    ['name' => 'Minyak goreng', 'qty' => '1', 'unit' => 'sdm', 'price' => 300],
                ],
                'estimated_cost' => 5700,
                'calories' => 250,
                'protein' => 9.5,
                'fat' => 10.0,
                'carbs' => 30.0,
                'preparation_steps' => "Potong wortel kecil-kecil, rebus kacang polong\nKocok telur, buat orak-arik\nTumis bawang putih dengan minyak\nMasukkan wortel dan kacang polong\nTambahkan nasi, aduk rata\nMasukkan telur orak-arik\nBeri sedikit kecap manis\nAduk rata dan sajikan",
                'portion_guide' => '¾ mangkok kecil',
                'uses_local_ingredients' => true,
            ],
            [
                'name' => 'Perkedel Ikan Sayur',
                'description' => 'Perkedel lembut dari ikan dan sayuran. Finger food yang sempurna untuk melatih makan sendiri.',
                'age_group' => '12-24',
                'ingredients' => [
                    ['name' => 'Ikan tongkol', 'qty' => '50', 'unit' => 'gram', 'price' => 2500],
                    ['name' => 'Kentang', 'qty' => '100', 'unit' => 'gram', 'price' => 1500],
                    ['name' => 'Wortel', 'qty' => '30', 'unit' => 'gram', 'price' => 500],
                    ['name' => 'Daun bawang', 'qty' => '5', 'unit' => 'gram', 'price' => 300],
                    ['name' => 'Telur', 'qty' => '1', 'unit' => 'butir', 'price' => 2500],
                    ['name' => 'Minyak goreng', 'qty' => '100', 'unit' => 'ml', 'price' => 1500],
                ],
                'estimated_cost' => 8800,
                'calories' => 220,
                'protein' => 14.0,
                'fat' => 11.0,
                'carbs' => 16.5,
                'preparation_steps' => "Rebus dan haluskan kentang\nRebus ikan, buang duri, suwir halus\nParut wortel halus, iris daun bawang\nCampurkan kentang, ikan, wortel, daun bawang\nBentuk bulat pipih\nCelupkan ke telur kocok\nGoreng dengan api kecil hingga keemasan\nTiriskan minyak, sajikan hangat",
                'portion_guide' => '2-3 buah perkedel',
                'uses_local_ingredients' => true,
            ],
            [
                'name' => 'Sup Makaroni Sayur Ayam',
                'description' => 'Sup makaroni hangat dengan potongan ayam dan sayuran. Lengkap gizinya dan disukai anak-anak.',
                'age_group' => '12-24',
                'ingredients' => [
                    ['name' => 'Makaroni', 'qty' => '50', 'unit' => 'gram', 'price' => 1500],
                    ['name' => 'Dada ayam', 'qty' => '30', 'unit' => 'gram', 'price' => 2500],
                    ['name' => 'Wortel', 'qty' => '30', 'unit' => 'gram', 'price' => 500],
                    ['name' => 'Buncis', 'qty' => '20', 'unit' => 'gram', 'price' => 500],
                    ['name' => 'Kentang', 'qty' => '50', 'unit' => 'gram', 'price' => 750],
                    ['name' => 'Bawang putih', 'qty' => '2', 'unit' => 'siung', 'price' => 300],
                    ['name' => 'Seledri', 'qty' => '5', 'unit' => 'gram', 'price' => 200],
                    ['name' => 'Minyak zaitun', 'qty' => '5', 'unit' => 'ml', 'price' => 500],
                ],
                'estimated_cost' => 6750,
                'calories' => 200,
                'protein' => 11.0,
                'fat' => 5.5,
                'carbs' => 25.0,
                'preparation_steps' => "Rebus makaroni sampai al dente, tiriskan\nPotong ayam kecil, wortel, buncis, dan kentang\nTumis bawang putih dengan minyak zaitun\nMasukkan ayam, masak hingga berubah warna\nTambahkan air, kentang, dan wortel\nMasak hingga sayuran empuk\nMasukkan buncis dan makaroni\nTaburi seledri, sajikan hangat",
                'portion_guide' => '¾ mangkok kecil',
                'uses_local_ingredients' => true,
            ],
        ];

        foreach ($mealPlans as $plan) {
            MealPlan::updateOrCreate(
                ['name' => $plan['name']],
                $plan
            );
        }

        $this->command->info('✅ ' . count($mealPlans) . ' resep MPASI berhasil ditambahkan!');
    }
}
