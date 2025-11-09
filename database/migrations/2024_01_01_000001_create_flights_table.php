<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('flights', function (Blueprint $table) {
            $table->id();
            $table->string('flight_number');
            $table->string('airline');
            $table->string('airline_logo')->nullable();
            $table->string('departure_airport');
            $table->string('arrival_airport');
            $table->string('departure_city');
            $table->string('arrival_city');
            $table->dateTime('departure_time');
            $table->dateTime('arrival_time');
            $table->integer('duration_minutes');
            $table->integer('stops')->default(0);
            $table->decimal('price', 10, 2);
            $table->string('currency', 3)->default('FCFA');
            $table->string('cabin_class');
            $table->integer('available_seats')->nullable();
            $table->json('amenities')->nullable();
            $table->string('external_id')->nullable();
            $table->timestamps();
            
            $table->index(['departure_city', 'arrival_city', 'departure_time']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('flights');
    }
};
