<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hotels', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('city');
            $table->string('country');
            $table->text('address');
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->integer('stars')->default(0);
            $table->decimal('rating', 3, 2)->default(0);
            $table->integer('review_count')->default(0);
            $table->decimal('price_per_night', 10, 2);
            $table->string('currency', 3)->default('FCFA');
            $table->json('images')->nullable();
            $table->json('amenities')->nullable();
            $table->string('external_id')->nullable();
            $table->timestamps();
            
            $table->index(['city', 'stars', 'price_per_night']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hotels');
    }
};
