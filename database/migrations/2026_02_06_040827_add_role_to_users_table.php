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
            $table->enum('role', ['kader', 'ortu', 'admin'])->default('ortu')->after('email');
            $table->string('phone')->nullable()->after('role');
            $table->foreignId('posyandu_id')->nullable()->constrained()->onDelete('set null')->after('phone');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['posyandu_id']);
            $table->dropColumn(['role', 'phone', 'posyandu_id']);
        });
    }
};
