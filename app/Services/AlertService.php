<?php

namespace App\Services;

use App\Models\Child;
use App\Models\Alert;
use Illuminate\Support\Facades\DB;

/**
 * Alert Detection Service
 * Detects potential growth issues and creates alerts
 */
class AlertService
{
    /**
     * Check all growth records and generate alerts
     */
    public static function checkAndGenerateAlerts(Child $child)
    {
        $alerts = [];

        // Check for weight stagnation (no weight gain in 2 consecutive months)
        if ($weightAlert = self::checkWeightStagnation($child)) {
            $alerts[] = $weightAlert;
        }

        // Check for stunting risk
        if ($stuntingAlert = self::checkStuntingRisk($child)) {
            $alerts[] = $stuntingAlert;
        }

        // Check for underweight
        if ($underweightAlert = self::checkUnderweight($child)) {
            $alerts[] = $underweightAlert;
        }

        return $alerts;
    }

    /**
     * Check if weight hasn't increased in 2 consecutive measurements
     */
    protected static function checkWeightStagnation(Child $child)
    {
        $records = $child->growthRecords()
            ->orderBy('measurement_date', 'desc')
            ->take(3)
            ->get();

        if ($records->count() < 3) {
            return null;
        }

        // Check if weight hasn't increased in last 2 measurements
        $latest = $records[0];
        $previous = $records[1];
        $older = $records[2];

        if ($latest->weight <= $previous->weight && $previous->weight <= $older->weight) {
            // Weight stagnant for 2 periods
            $existingAlert = Alert::where('child_id', $child->id)
                ->where('type', Alert::TYPE_WEIGHT_STAGNANT)
                ->where('status', Alert::STATUS_ACTIVE)
                ->first();

            if (!$existingAlert) {
                return Alert::create([
                    'child_id' => $child->id,
                    'type' => Alert::TYPE_WEIGHT_STAGNANT,
                    'severity' => Alert::SEVERITY_HIGH,
                    'title' => 'Berat Badan Tidak Naik',
                    'description' => 'Berat badan anak tidak mengalami kenaikan dalam 2 kali pengukuran terakhir.',
                    'recommendation' => 'Segera periksakan ke puskesmas. Tingkatkan asupan gizi dan pantau pola makan anak.',
                    'status' => Alert::STATUS_ACTIVE,
                ]);
            }
        }

        return null;
    }

    /**
     * Check for stunting risk based on height-for-age
     */
    protected static function checkStuntingRisk(Child $child)
    {
        $latestRecord = $child->getLatestGrowthRecord();

        if (!$latestRecord) {
            return null;
        }

        $ageInMonths = $child->getAgeInMonths();
        $expectedHeight = GrowthStatusService::getExpectedHeight($ageInMonths, $child->gender);
        $heightPercentage = ($latestRecord->height / $expectedHeight) * 100;

        // Check if there's an existing active stunting alert
        $existingAlert = Alert::where('child_id', $child->id)
            ->where('type', Alert::TYPE_STUNTING_RISK)
            ->where('status', Alert::STATUS_ACTIVE)
            ->first();

        // If height is less than 90% of expected, risk of stunting
        if ($heightPercentage < 90) {
            if (!$existingAlert) {
                return Alert::create([
                    'child_id' => $child->id,
                    'type' => Alert::TYPE_STUNTING_RISK,
                    'severity' => Alert::SEVERITY_HIGH,
                    'title' => 'Risiko Stunting',
                    'description' => 'Tinggi badan anak di bawah standar untuk usianya, berisiko stunting.',
                    'recommendation' => 'Konsultasi dengan tenaga kesehatan. Berikan makanan bergizi tinggi protein dan kalsium. Pantau perkembangan secara rutin.',
                    'status' => Alert::STATUS_ACTIVE,
                ]);
            } else {
                // If it already exists and height is still < 90%, check if they have improved for 3 consecutive months
                $recordsForImprovement = $child->growthRecords()
                    ->orderBy('measurement_date', 'desc')
                    ->take(3)
                    ->get();
                
                if ($recordsForImprovement->count() == 3) {
                    $latest = $recordsForImprovement[0];
                    $prev = $recordsForImprovement[1];
                    $older = $recordsForImprovement[2];
                    
                    // Progress meningkat dalam 3 bulan: Tinggi badan selalu naik
                    if ($latest->height > $prev->height && $prev->height > $older->height) {
                        self::resolveAlert($existingAlert->id);
                    }
                }
            }
        } elseif ($existingAlert) {
            // If height is >= 90%, they are no longer at risk, so resolve the alert
            self::resolveAlert($existingAlert->id);
        }

        return null;
    }

    /**
     * Check for underweight condition
     */
    protected static function checkUnderweight(Child $child)
    {
        $latestRecord = $child->getLatestGrowthRecord();

        if (!$latestRecord || $latestRecord->status === 'critical') {
            $existingAlert = Alert::where('child_id', $child->id)
                ->where('type', Alert::TYPE_UNDERWEIGHT)
                ->where('status', Alert::STATUS_ACTIVE)
                ->first();

            if (!$existingAlert) {
                return Alert::create([
                    'child_id' => $child->id,
                    'type' => Alert::TYPE_UNDERWEIGHT,
                    'severity' => Alert::SEVERITY_HIGH,
                    'title' => 'Gizi Buruk',
                    'description' => 'Status gizi anak berada dalam kategori buruk dan memerlukan perhatian khusus.',
                    'recommendation' => 'Rujuk ke puskesmas/rumah sakit segera. Diperlukan intervensi gizi intensif dan pemantauan kesehatan rutin.',
                    'status' => Alert::STATUS_ACTIVE,
                ]);
            }
        }

        return null;
    }

    /**
     * Resolve an alert
     */
    public static function resolveAlert($alertId)
    {
        $alert = Alert::find($alertId);
        if ($alert) {
            $alert->update([
                'status' => Alert::STATUS_RESOLVED,
                'resolved_at' => now(),
            ]);
        }
        return $alert;
    }
}
