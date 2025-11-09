<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->string('brand');
            $table->string('model');
            $table->string('category');
            $table->integer('year');
            $table->integer('seats');
            $table->string('transmission');
            $table->string('fuel_type');
            $table->decimal('price_per_day', 10, 2);
            $table->string('currency', 3)->default('FCFA');
            $table->string('pickup_location');
            $table->string('city');
            $table->string('country');
            $table->json('images')->nullable();
            $table->json('features')->nullable();
            $table->boolean('available')->default(true);
            $table->string('external_id')->nullable();
            $table->timestamps();
            
            $table->index(['city', 'category', 'price_per_day']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
