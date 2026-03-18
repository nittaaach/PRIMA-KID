<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alert extends Model
{
    protected $fillable = [
        'child_id',
        'type',
        'severity',
        'title',
        'description',
        'recommendation',
        'status',
        'resolved_at',
    ];

    protected $casts = [
        'resolved_at' => 'datetime',
    ];

    // Relationships
    public function child()
    {
        return $this->belongsTo(Child::class);
    }

    // Alert types
    const TYPE_WEIGHT_STAGNANT = 'weight_stagnant';
    const TYPE_STUNTING_RISK = 'stunting_risk';
    const TYPE_UNDERWEIGHT = 'underweight';
    const TYPE_OVERWEIGHT = 'overweight';

    // Severity levels
    const SEVERITY_LOW = 'low';
    const SEVERITY_MEDIUM = 'medium';
    const SEVERITY_HIGH = 'high';

    // Status
    const STATUS_ACTIVE = 'active';
    const STATUS_RESOLVED = 'resolved';

    /**
     * Get severity badge info
     */
    public function getSeverityInfo()
    {
        return match ($this->severity) {
            self::SEVERITY_HIGH => [
                'label' => 'Tinggi',
                'color' => 'red',
                'icon' => '🔴'
            ],
            self::SEVERITY_MEDIUM => [
                'label' => 'Sedang',
                'color' => 'yellow',
                'icon' => '🟡'
            ],
            self::SEVERITY_LOW => [
                'label' => 'Rendah',
                'color' => 'blue',
                'icon' => '🔵'
            ],
            default => [
                'label' => 'Unknown',
                'color' => 'gray',
                'icon' => '⚪'
            ]
        };
    }
}
