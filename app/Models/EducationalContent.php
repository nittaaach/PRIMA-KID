<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class EducationalContent extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'category',
        'target_age_group',
        'sub_category',
        'type',
        'content',
        'video_url',
        'thumbnail',
        'author',
        'published_at',
        'is_published',
        'view_count',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'is_published' => 'boolean',
        'view_count' => 'integer',
    ];

    // Category constants
    const CATEGORY_PREGNANCY = 'kehamilan';
    const CATEGORY_NUTRITION = 'nutrisi';
    const CATEGORY_DEVELOPMENT = 'tumbuh_kembang';
    const CATEGORY_IMMUNIZATION = 'imunisasi';
    const CATEGORY_HEALTH = 'kesehatan';
    const CATEGORY_PARENTING = 'parenting';

    // Type constants
    const TYPE_ARTICLE = 'article';
    const TYPE_VIDEO = 'video';

    // Age group constants
    const AGE_0_6_BULAN = '0-6_bulan';
    const AGE_6_12_BULAN = '6-12_bulan';
    const AGE_12_24_BULAN = '12-24_bulan';
    const AGE_2_6_TAHUN = '2-6_tahun';
    const AGE_SEMUA = 'semua_usia';

    // Sub-category constants
    const SUB_ASI = 'asi';
    const SUB_IMD = 'imd';
    const SUB_MPASI = 'mpasi';
    const SUB_TANDA_BAHAYA = 'tanda_bahaya';
    const SUB_PERAWATAN_BAYI = 'perawatan_bayi';
    const SUB_STIMULASI = 'stimulasi';
    const SUB_GIZI = 'gizi';

    /**
     * Get all categories
     */
    public static function getCategories()
    {
        return [
            self::CATEGORY_PREGNANCY => '🤰 Kehamilan',
            self::CATEGORY_NUTRITION => '🍎 Nutrisi & MPASI',
            self::CATEGORY_DEVELOPMENT => '👶 Tumbuh Kembang',
            self::CATEGORY_IMMUNIZATION => '💉 Imunisasi',
            self::CATEGORY_HEALTH => '🏥 Kesehatan',
            self::CATEGORY_PARENTING => '👨‍👩‍👧 Parenting',
        ];
    }

    /**
     * Get all age groups
     */
    public static function getAgeGroups()
    {
        return [
            self::AGE_0_6_BULAN => '👶 0-6 Bulan',
            self::AGE_6_12_BULAN => '🍼 6-12 Bulan',
            self::AGE_12_24_BULAN => '🧒 12-24 Bulan',
            self::AGE_2_6_TAHUN => '🧒 2-6 Tahun',
            self::AGE_SEMUA => '👨‍👩‍👧 Semua Usia',
        ];
    }

    /**
     * Get all sub-categories
     */
    public static function getSubCategories()
    {
        return [
            self::SUB_ASI => '🤱 ASI & Menyusui',
            self::SUB_IMD => '👶 Inisiasi Menyusu Dini',
            self::SUB_MPASI => '🥣 MPASI',
            self::SUB_TANDA_BAHAYA => '⚠️ Tanda Bahaya',
            self::SUB_PERAWATAN_BAYI => '🛁 Perawatan Bayi',
            self::SUB_STIMULASI => '🧩 Stimulasi',
            self::SUB_GIZI => '🥗 Gizi',
        ];
    }

    /**
     * Get category display name
     */
    public function getCategoryDisplay()
    {
        $categories = self::getCategories();
        return $categories[$this->category] ?? $this->category;
    }

    /**
     * Get age group display name
     */
    public function getAgeGroupDisplay()
    {
        if (!$this->target_age_group) return null;
        $ageGroups = self::getAgeGroups();
        return $ageGroups[$this->target_age_group] ?? $this->target_age_group;
    }

    /**
     * Get sub-category display name
     */
    public function getSubCategoryDisplay()
    {
        if (!$this->sub_category) return null;
        $subCategories = self::getSubCategories();
        return $subCategories[$this->sub_category] ?? $this->sub_category;
    }

    /**
     * Get category badge color
     */
    public function getCategoryColor()
    {
        return match ($this->category) {
            self::CATEGORY_PREGNANCY => 'pink',
            self::CATEGORY_NUTRITION => 'green',
            self::CATEGORY_DEVELOPMENT => 'blue',
            self::CATEGORY_IMMUNIZATION => 'purple',
            self::CATEGORY_HEALTH => 'red',
            self::CATEGORY_PARENTING => 'amber',
            default => 'gray'
        };
    }

    /**
     * Get age group badge color
     */
    public function getAgeGroupColor()
    {
        return match ($this->target_age_group) {
            self::AGE_0_6_BULAN => 'rose',
            self::AGE_6_12_BULAN => 'orange',
            self::AGE_12_24_BULAN => 'cyan',
            self::AGE_2_6_TAHUN => 'indigo',
            self::AGE_SEMUA => 'slate',
            default => 'gray'
        };
    }

    /**
     * Get type display name
     */
    public function getTypeDisplay()
    {
        return match ($this->type) {
            self::TYPE_ARTICLE => '📄 Artikel',
            self::TYPE_VIDEO => '🎥 Video',
            default => $this->type
        };
    }

    /**
     * Generate slug from title
     */
    public static function generateSlug($title)
    {
        return Str::slug($title);
    }

    /**
     * Increment view count
     */
    public function incrementViews()
    {
        $this->increment('view_count');
    }

    /**
     * Scope: Published only
     */
    public function scopePublished($query)
    {
        return $query->where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    /**
     * Scope: By category
     */
    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Scope: By age group
     */
    public function scopeByAgeGroup($query, $ageGroup)
    {
        if ($ageGroup === self::AGE_SEMUA) {
            return $query;
        }
        return $query->where(function ($q) use ($ageGroup) {
            $q->where('target_age_group', $ageGroup)
              ->orWhere('target_age_group', self::AGE_SEMUA);
        });
    }

    /**
     * Scope: By type
     */
    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope: Search
     */
    public function scopeSearch($query, $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('title', 'like', "%{$keyword}%")
                ->orWhere('content', 'like', "%{$keyword}%");
        });
    }
}
