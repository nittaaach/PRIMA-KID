<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('educational_contents', function (Blueprint $table) {
            $table->string('target_age_group')->nullable()->after('category');
            $table->string('sub_category')->nullable()->after('target_age_group');

            $table->index('target_age_group');
            $table->index('sub_category');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('educational_contents', function (Blueprint $table) {
            $table->dropIndex(['target_age_group']);
            $table->dropIndex(['sub_category']);
            $table->dropColumn(['target_age_group', 'sub_category']);
        });
    }
};
