<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('meal_plans', function (Blueprint $table) {
            $table->integer('calories')->nullable()->after('estimated_cost');
            $table->decimal('protein', 5, 1)->nullable()->after('calories');
            $table->decimal('fat', 5, 1)->nullable()->after('protein');
            $table->decimal('carbs', 5, 1)->nullable()->after('fat');
        });
    }

    public function down(): void
    {
        Schema::table('meal_plans', function (Blueprint $table) {
            $table->dropColumn(['calories', 'protein', 'fat', 'carbs']);
        });
    }
};
