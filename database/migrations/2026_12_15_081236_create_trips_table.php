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
        Schema::create('trips', function (Blueprint $table) {
            $table->id();
             $table->date('trip_date');
            $table->string('direction', 10);                   // outbound | return
            $table->foreignId('time_slot_id')->constrained()->restrictOnDelete();
            $table->foreignId('vehicle_id')->constrained()->restrictOnDelete();
            $table->string('status', 10)->default('draft');    // draft (اقتراح) | published (معتمدة)
            $table->timestamps();

            // نفس الحافلة ما بتنحجز مرتين بنفس التاريخ والاتجاه والوقت
            $table->unique(['trip_date', 'direction', 'time_slot_id', 'vehicle_id'], 'trips_vehicle_slot_unique');
            $table->index(['trip_date', 'status']);
    
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trips');
    }
};
