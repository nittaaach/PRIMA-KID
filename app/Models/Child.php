<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Child extends Model
{
    protected $fillable = [
        'user_id',
        'posyandu_id',
        'name',
        'nik',
        'date_of_birth',
        'place_of_birth',
        'gender',
        'birth_weight',
        'birth_length',
        'birth_head_circumference',
        'blood_type',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'birth_weight' => 'decimal:2',
        'birth_length' => 'decimal:2',
        'birth_head_circumference' => 'decimal:2',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function posyandu()
    {
        return $this->belongsTo(Posyandu::class);
    }

    public function growthRecords()
    {
        return $this->hasMany(GrowthRecord::class);
    }

    public function immunizationRecords()
    {
        return $this->hasMany(ImmunizationRecord::class);
    }

    public function attendanceRecords()
    {
        return $this->hasMany(AttendanceRecord::class);
    }

    public function breastfeedingRecords()
    {
        return $this->hasMany(BreastfeedingRecord::class);
    }

    public function alerts()
    {
        return $this->hasMany(Alert::class);
    }

    // Helper methods
    public function getAgeInMonths()
    {
        return $this->date_of_birth->diffInMonths(now());
    }

    public function getAgeDisplay()
    {
        $totalDays = $this->date_of_birth->diffInDays(now());
        $months = floor($totalDays / 30);
        $days = $totalDays % 30;

        if ($days > 0) {
            return "{$months} bulan {$days} hari";
        }

        return "{$months} bulan";
    }

    public function getLatestGrowthRecord()
    {
        return $this->growthRecords()->latest('measurement_date')->first();
    }
}
