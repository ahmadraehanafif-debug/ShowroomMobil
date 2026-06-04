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
        Schema::create('car_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('car_id')->constrained()->onDelete('cascade');
            $table->integer('mileage')->nullable(); // in km
            $table->integer('horsepower')->nullable();
            $table->integer('torque')->nullable();
            $table->decimal('fuel_consumption', 4, 2)->nullable(); // L/100km
            $table->string('dimensions')->nullable(); // Length x Width x Height
            $table->integer('weight')->nullable(); // in kg
            $table->string('warranty')->nullable(); // e.g., "3 years/100,000 km"
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('car_details');
    }
};
