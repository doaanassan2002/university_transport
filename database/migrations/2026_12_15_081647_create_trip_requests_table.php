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
        Schema::create('trip_requests', function (Blueprint $table) {
            $table->id();
             $table->foreignId('student_id')->constrained('users')->restrictOnDelete();

            $table->string('direction', 10);                   // outbound | return
            $table->date('trip_date');
            $table->foreignId('stop_id')->constrained()->restrictOnDelete();
            $table->foreignId('time_slot_id')->constrained()->restrictOnDelete();  // الوقت يلي اختاره الطالب
            //  $table->foreignId('trip_id')->constrained()->nullOnDelete();
            $table->foreignId('trip_id')->nullable()->constrained()->nullOnDelete();   // صح
            $table->string('status', 10)->default('pending');  // pending | confirmed | completed | cancelled | rejected
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();

            // = 1 للطلب الفعّال، و NULL للملغى والمرفوض (فبيقدر الطالب يطلب من جديد بعد الإلغاء)
            $table->unsignedTinyInteger('active_key')
                ->nullable()
                ->virtualAs("IF(status IN ('cancelled','rejected'), NULL, 1)");

            // طلب فعّال واحد فقط لكل طالب بكل اتجاه وتاريخ (القاعدة نفسها بتمنع التكرار)
            $table->unique(['student_id', 'direction', 'trip_date', 'active_key'], 'trip_requests_active_unique');

            // لشاشة رحلاتي والهوم
            $table->index(['student_id', 'status', 'trip_date'], 'trip_requests_student_idx');
            // لتجميع الطلبات عند المشرف
            $table->index(['trip_date', 'direction', 'stop_id', 'time_slot_id', 'status'], 'trip_requests_grouping_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trip_requests');
    }
};
