<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('booking_reference')->unique();
            $table->morphs('bookable');
            $table->enum('status', ['pending', 'confirmed', 'cancelled', 'completed'])->default('pending');
            $table->integer('quantity')->default(1);
            $table->decimal('total_price', 10, 2);
            $table->string('currency', 3)->default('FCFA');
            $table->json('passenger_details')->nullable();
            $table->json('special_requests')->nullable();
            $table->date('booking_date');
            $table->date('travel_date');
            $table->timestamps();
            
            $table->index(['user_id', 'status']);
            $table->index('booking_reference');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
