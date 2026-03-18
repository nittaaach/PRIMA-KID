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
        Schema::create('meal_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->enum('age_group', ['6-8', '9-11', '12-24']); // months
            $table->json('ingredients'); // [{name, qty, unit, price}]
            $table->decimal('estimated_cost', 10, 2)->default(0);
            $table->text('preparation_steps')->nullable();
            $table->string('portion_guide')->nullable();
            $table->boolean('uses_local_ingredients')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meal_plans');
    }
};
