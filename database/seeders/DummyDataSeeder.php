<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Child;
use App\Models\GrowthRecord;
use App\Services\AlertService;
use Carbon\Carbon;

class DummyDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create some sample children with growth records
        $this->createHealthyChild();
        $this->createChildWithWeightStagnation();
        $this->createChildWithStuntingRisk();
    }

    /**
     * Create a healthy child with normal growth
     */
    protected function createHealthyChild()
    {
        $child = Child::firstOrCreate(
            ['nik' => '3276101234567890'],
            [
                'user_id' => 2, // ortu1
                'posyandu_id' => 1,
                'name' => 'Budi Santoso',
                'date_of_birth' => Carbon::now()->subMonths(12),
                'place_of_birth' => 'Bandung',
                'gender' => 'L',
                'birth_weight' => 3.2,
                'birth_length' => 49.5,
                'birth_head_circumference' => 34.0,
                'blood_type' => 'O',
            ]
        );

        // Create growth records showing healthy growth
        $baseDate = Carbon::now()->subMonths(11);
        $weights = [3.5, 4.2, 4.9, 5.6, 6.3, 7.0, 7.7, 8.4, 9.0, 9.5, 10.0, 10.5];
        $heights = [51, 54, 57, 60, 63, 66, 69, 72, 74, 76, 78, 80];

        for ($i = 0; $i < 12; $i++) {
            GrowthRecord::create([
                'child_id' => $child->id,
                'measurement_date' => $baseDate->copy()->addMonths($i),
                'weight' => $weights[$i],
                'height' => $heights[$i],
                'head_circumference' => 34 + ($i * 1.5),
                'arm_circumference' => 11 + ($i * 0.3),
                'status' => 'normal',
                'notes' => $i === 11 ? 'Perkembangan sangat baik' : null,
            ]);
        }
    }

    /**
     * Create child with weight stagnation (trigger alert)
     */
    protected function createChildWithWeightStagnation()
    {
        $child = Child::firstOrCreate(
            ['nik' => '3276109876543210'],
            [
                'user_id' => 2,
                'posyandu_id' => 1,
                'name' => 'Siti Nurhaliza',
                'date_of_birth' => Carbon::now()->subMonths(10),
                'place_of_birth' => 'Jakarta',
                'gender' => 'P',
                'birth_weight' => 3.0,
                'birth_length' => 48.0,
                'birth_head_circumference' => 33.5,
                'blood_type' => 'A',
            ]
        );

        // Growth records with weight stagnation in last 2 months
        $baseDate = Carbon::now()->subMonths(9);
        $weights = [3.3, 4.0, 4.7, 5.4, 6.1, 6.8, 7.2, 7.2, 7.1, 7.1]; // Stagnant!
        $heights = [50, 53, 56, 59, 62, 65, 68, 70, 72, 73];

        for ($i = 0; $i < 10; $i++) {
            GrowthRecord::create([
                'child_id' => $child->id,
                'measurement_date' => $baseDate->copy()->addMonths($i),
                'weight' => $weights[$i],
                'height' => $heights[$i],
                'head_circumference' => 33.5 + ($i * 1.2),
                'status' => $i >= 7 ? 'warning' : 'normal',
            ]);
        }

        // Generate alert
        AlertService::checkAndGenerateAlerts($child);
    }

    /**
     * Create child with stunting risk
     */
    protected function createChildWithStuntingRisk()
    {
        $child = Child::firstOrCreate(
            ['nik' => '3276105555666777'],
            [
                'user_id' => 2,
                'posyandu_id' => 1,
                'name' => 'Ahmad Rizki',
                'date_of_birth' => Carbon::now()->subMonths(18),
                'place_of_birth' => 'Depok',
                'gender' => 'L',
                'birth_weight' => 2.8,
                'birth_length' => 47.0,
                'birth_head_circumference' => 32.0,
                'blood_type' => 'B',
            ]
        );

        // Growth records with below-average height (stunting risk)
        $baseDate = Carbon::now()->subMonths(17);
        $weights = [3.0, 3.5, 4.0, 4.5, 5.0, 5.5, 6.0, 6.5, 7.0, 7.5, 8.0, 8.5, 9.0, 9.5, 10.0, 10.5, 11.0, 11.5];
        $heights = [48, 50, 52, 54, 56, 58, 60, 62, 64, 66, 68, 69, 70, 71, 72, 73, 74, 75]; // Below expected!

        for ($i = 0; $i < 18; $i++) {
            GrowthRecord::create([
                'child_id' => $child->id,
                'measurement_date' => $baseDate->copy()->addMonths($i),
                'weight' => $weights[$i],
                'height' => $heights[$i],
                'head_circumference' => 32 + ($i * 1.0),
                'status' => $i >= 12 ? 'warning' : 'normal',
                'notes' => $i === 17 ? 'Tinggi badan di bawah rata-rata' : null,
            ]);
        }

        // Generate alert
        AlertService::checkAndGenerateAlerts($child);
    }
}
