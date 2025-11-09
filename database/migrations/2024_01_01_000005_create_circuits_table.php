<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('circuits', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description');
            $table->string('destination');
            $table->string('country');
            $table->integer('duration_days');
            $table->json('itinerary');
            $table->date('start_date');
            $table->date('end_date');
            $table->decimal('price_per_person', 10, 2);
            $table->string('currency', 3)->default('FCFA');
            $table->json('images')->nullable();
            $table->json('included_services')->nullable();
            $table->integer('max_participants')->nullable();
            $table->integer('available_spots')->nullable();
            $table->string('difficulty_level')->nullable();
            $table->string('external_id')->nullable();
            $table->timestamps();
            
            $table->index(['destination', 'start_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('circuits');
    }
};
