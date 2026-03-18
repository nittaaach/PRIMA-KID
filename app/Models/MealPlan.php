<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MealPlan extends Model
{
    protected $fillable = [
        'name',
        'description',
        'age_group',
        'ingredients',
        'estimated_cost',
        'preparation_steps',
        'portion_guide',
        'uses_local_ingredients',
        'calories',
        'protein',
        'fat',
        'carbs',
    ];

    protected $casts = [
        'ingredients' => 'array',
        'estimated_cost' => 'decimal:2',
        'uses_local_ingredients' => 'boolean',
        'calories' => 'integer',
        'protein' => 'decimal:1',
        'fat' => 'decimal:1',
        'carbs' => 'decimal:1',
    ];

    // Age group constants
    const AGE_6_8 = '6-8';
    const AGE_9_11 = '9-11';
    const AGE_12_24 = '12-24';

    /**
     * Get all age groups with labels
     */
    public static function getAgeGroups()
    {
        return [
            self::AGE_6_8 => '👶 6-8 Bulan',
            self::AGE_9_11 => '🍼 9-11 Bulan',
            self::AGE_12_24 => '🧒 12-24 Bulan',
        ];
    }

    /**
     * Get age group display
     */
    public function getAgeGroupDisplay()
    {
        $groups = self::getAgeGroups();
        return $groups[$this->age_group] ?? $this->age_group;
    }

    /**
     * Get age group color
     */
    public function getAgeGroupColor()
    {
        return match ($this->age_group) {
            self::AGE_6_8 => 'rose',
            self::AGE_9_11 => 'orange',
            self::AGE_12_24 => 'emerald',
            default => 'gray'
        };
    }

    /**
     * Get age group description (texture/tips)
     */
    public function getAgeGroupTips()
    {
        return match ($this->age_group) {
            self::AGE_6_8 => 'Tekstur halus (puree). Porsi 2-3 sdm, 2x sehari.',
            self::AGE_9_11 => 'Tekstur cincang halus. Porsi ½ mangkok, 3x sehari.',
            self::AGE_12_24 => 'Tekstur keluarga dipotong kecil. Porsi ¾ mangkok, 3x sehari + 2 snack.',
            default => ''
        };
    }

    /**
     * Calculate total cost from ingredients
     */
    public function getTotalCost()
    {
        if (!is_array($this->ingredients)) return 0;

        return collect($this->ingredients)->sum('price');
    }

    /**
     * Get formatted cost
     */
    public function getFormattedCost()
    {
        return 'Rp ' . number_format((float) $this->estimated_cost, 0, ',', '.');
    }

    /**
     * Scope: By age group
     */
    public function scopeByAgeGroup($query, $ageGroup)
    {
        return $query->where('age_group', $ageGroup);
    }

    /**
     * Scope: Local ingredients only
     */
    public function scopeLocalOnly($query)
    {
        return $query->where('uses_local_ingredients', true);
    }

    /**
     * Scope: Budget friendly (under certain price)
     */
    public function scopeBudgetUnder($query, $maxCost)
    {
        return $query->where('estimated_cost', '<=', $maxCost);
    }

    /**
     * Scope: Search by name
     */
    public function scopeSearch($query, $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('name', 'like', "%{$keyword}%")
              ->orWhere('description', 'like', "%{$keyword}%");
        });
    }
}
