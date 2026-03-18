<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('parent_type', ['ayah', 'ibu'])->nullable()->after('posyandu_id');
            $table->enum('blood_type', ['A', 'B', 'AB', 'O'])->nullable()->after('parent_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['parent_type', 'blood_type']);
        });
    }
};
