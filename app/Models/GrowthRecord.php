<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GrowthRecord extends Model
{
    protected $fillable = [
        'child_id',
        'measurement_date',
        'weight',
        'height',
        'head_circumference',
        'arm_circumference',
        'status',
        'notes',
    ];

    protected $casts = [
        'measurement_date' => 'date',
        'weight' => 'decimal:2',
        'height' => 'decimal:2',
        'head_circumference' => 'decimal:2',
        'arm_circumference' => 'decimal:2',
    ];

    // Relationships
    public function child()
    {
        return $this->belongsTo(Child::class);
    }
}
