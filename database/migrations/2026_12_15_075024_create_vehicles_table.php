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
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('number')->unique();  // رقم الحافلة (12)
            $table->string('plate', 20)->unique();             // رقم اللوحة
            $table->unsignedSmallInteger('capacity');          // السعة الاستيعابية (عدد الركاب)
            $table->boolean('is_active')->default(true);       // متاحة للعمل أو لا (صيانة...)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
    
};
