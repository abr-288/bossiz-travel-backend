<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cruises', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description');
            $table->string('cruise_line');
            $table->string('ship_name');
            $table->string('departure_port');
            $table->string('arrival_port');
            $table->date('departure_date');
            $table->date('arrival_date');
            $table->integer('duration_days');
            $table->json('itinerary')->nullable();
            $table->decimal('price_per_person', 10, 2);
            $table->string('currency', 3)->default('FCFA');
            $table->json('images')->nullable();
            $table->json('amenities')->nullable();
            $table->integer('available_cabins')->nullable();
            $table->string('external_id')->nullable();
            $table->timestamps();
            
            $table->index(['departure_port', 'departure_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cruises');
    }
};
