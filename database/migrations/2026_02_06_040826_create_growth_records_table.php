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
        Schema::create('growth_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('child_id')->constrained()->onDelete('cascade');
            $table->foreignId('recorded_by')->nullable()->constrained('users')->onDelete('set null'); // kader
            $table->date('measurement_date');
            $table->decimal('weight', 5, 2); // in kg
            $table->decimal('height', 5, 2); // in cm (TB/PB)
            $table->decimal('head_circumference', 5, 2)->nullable(); // in cm
            $table->decimal('arm_circumference', 5, 2)->nullable(); // in cm (LILA)
            $table->string('status')->default('normal'); // normal, warning, critical
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('growth_records');
    }
};
