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
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->string('brand'); // Toyota, Honda, etc
            $table->string('model'); // Avanza, CR-V, etc
            $table->integer('year');
            $table->decimal('price', 12, 2); // Price in Indonesian Rupiah
            $table->string('engine_type'); // Petrol, Diesel, Hybrid
            $table->string('transmission'); // Manual, Automatic
            $table->string('fuel_type'); // Bensin, Solar, etc
            $table->integer('seating');
            $table->string('color');
            $table->string('image_path')->nullable();
            $table->longText('description')->nullable();
            $table->string('slug')->unique();
            $table->string('meta_description')->nullable();
            $table->integer('views')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
