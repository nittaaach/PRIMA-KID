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
        Schema::create('children', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null'); // parent
            $table->foreignId('posyandu_id')->nullable()->constrained()->onDelete('set null');
            $table->string('name');
            $table->string('nik', 16)->unique()->nullable();
            $table->date('date_of_birth');
            $table->string('place_of_birth')->nullable();
            $table->enum('gender', ['L', 'P']); // Laki-laki, Perempuan
            $table->decimal('birth_weight', 5, 2)->nullable(); // in kg
            $table->decimal('birth_length', 5, 2)->nullable(); // in cm
            $table->decimal('birth_head_circumference', 5, 2)->nullable(); // in cm
            $table->string('blood_type', 3)->nullable(); // A, B, AB, O
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('children');
    }
};
