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
        Schema::create('time_slots', function (Blueprint $table) {
            $table->id();
            $table->string('direction', 10);                   // outbound (ذهاب) | return (عودة)
            $table->time('time');                              // 07:30
            $table->boolean('is_active')->default(true);
            $table->unique(['direction', 'time']);             // نفس الوقت ما بيتكرر بنفس الاتجاه
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('time_slots');
    }
};
