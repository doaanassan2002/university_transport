<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StopController;
use App\Http\Controllers\SupervisorStopController;
use App\Http\Controllers\TimeSlotController;
use App\Http\Controllers\TripRequestController;

Route::prefix('v1')->group(function () {

    // ===== تطبيق الطالب =====
    Route::prefix('student/auth')->middleware('throttle:10,1')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'studentLogin']);
       
    });

    // ===== تطبيق المشرف (بدون register: الحسابات بتنشأ بالـ Seeder) =====
    Route::prefix('supervisor/auth')->middleware('throttle:10,1')->group(function () {
    Route::post('login', [AuthController::class, 'supervisorLogin']);
    });

    // ===== محمية بالتوكن =====
    Route::middleware('auth:sanctum')->group(function () {
    Route::post('auth/logout', [AuthController::class, 'logout']);
    Route::middleware('role:student')->prefix('student')->group(function () {

    Route::get('stops', [StopController::class, 'index']);//عرض المواقع 
    Route::get('time-slots', [TimeSlotController::class, 'active']);//عرض الاوقات المتاحة  
    
            // ميزة 3: طلب رحلة (ذهاب أو عودة)
            Route::post('trip-requests', [TripRequestController::class, 'store'])
                ->middleware('throttle:20,1');  
    });

    Route::middleware('role:supervisor')->prefix('supervisor')->group(function () {
    Route::get('stops', [SupervisorStopController::class, 'index']);//عرض المواقع 
    Route::post('stops', [SupervisorStopController::class, 'store']);//اضافة موقع
    Route::put('stops/{stop}', [SupervisorStopController::class, 'update']);//تعديل موقع
    Route::get('time-slots', [TimeSlotController::class, 'index']);//عرض الاقات المتاحة
    Route::post('time-slots', [TimeSlotController::class, 'store']);//اضافة وقت متاح
    Route::patch('time-slots/{time_slot}', [TimeSlotController::class, 'update']);// تعديل وقت متاح
           // Route::get('ping', fn () => response()->json(['ok' => true])); //مؤقت للاختبار،احذفيه لاحقاً
        });
    });
});