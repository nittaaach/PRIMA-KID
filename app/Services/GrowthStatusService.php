<?php

namespace App\Services;

/**
 * Growth Status Service
 * Determines child nutrition status based on WHO standards
 * 
 * Simplified logic for MVP - should be replaced with actual WHO z-score calculations
 */
class GrowthStatusService
{
    /**
     * Calculate growth status based on weight, height, and age
     * Returns: 'normal', 'warning', 'critical'
     */
    public static function calculateStatus($ageInMonths, $weight, $height, $gender = 'L')
    {
        // Simplified logic - In production, use WHO z-score tables

        // Weight-for-age assessment (simplified)
        $expectedWeight = self::getExpectedWeight($ageInMonths, $gender);
        $weightPercentage = ($weight / $expectedWeight) * 100;

        // Height-for-age assessment (simplified)
        $expectedHeight = self::getExpectedHeight($ageInMonths, $gender);
        $heightPercentage = ($height / $expectedHeight) * 100;

        // Determine status
        if ($weightPercentage < 70 || $heightPercentage < 85) {
            return 'critical'; // Gizi buruk / Stunting
        } elseif ($weightPercentage < 80 || $heightPercentage < 90) {
            return 'warning'; // Gizi kurang / Berisiko stunting
        } else {
            return 'normal'; // Gizi baik
        }
    }

    /**
     * Get expected weight based on age and gender (simplified)
     * In production, use WHO child growth standards
     */
    public static function getExpectedWeight($ageInMonths, $gender)
    {
        // Simplified linear approximation
        // Birth: ~3.5kg, 12 months: ~9.5kg, 24 months: ~12kg
        if ($ageInMonths <= 12) {
            return 3.5 + ($ageInMonths * 0.5); // ~0.5kg per month
        } else {
            return 9.5 + (($ageInMonths - 12) * 0.2); // ~0.2kg per month after 12mo
        }
    }

    /**
     * Get expected height based on age and gender (simplified)
     * In production, use WHO child growth standards
     */
    public static function getExpectedHeight($ageInMonths, $gender)
    {
        // Simplified linear approximation
        // Birth: ~50cm, 12 months: ~75cm, 24 months: ~87cm
        if ($ageInMonths <= 12) {
            return 50 + ($ageInMonths * 2); // ~2cm per month
        } else {
            return 75 + (($ageInMonths - 12) * 1); // ~1cm per month after 12mo
        }
    }

    /**
     * Get status display info
     */
    public static function getStatusInfo($status)
    {
        return match ($status) {
            'normal' => [
                'label' => 'Gizi Baik',
                'icon' => '🟢',
                'color' => 'green',
                'description' => 'Pertumbuhan sesuai standar'
            ],
            'warning' => [
                'label' => 'Perlu Perhatian',
                'icon' => '🟡',
                'color' => 'yellow',
                'description' => 'Berisiko gangguan pertumbuhan'
            ],
            'critical' => [
                'label' => 'Perlu Tindakan',
                'icon' => '🔴',
                'color' => 'red',
                'description' => 'Memerlukan intervensi segera'
            ],
            default => [
                'label' => 'Belum Dinilai',
                'icon' => '⚪',
                'color' => 'gray',
                'description' => 'Status belum ditentukan'
            ]
        };
    }
}
