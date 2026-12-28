<?php

return [
    // الأوقات يلي بيعرّفها المشرف لازم تكون من مضاعفات هالخطوة (07:00، 07:15، 07:30...)
    'time_slot_step_minutes' => (int) env('TRANSPORT_TIME_SLOT_STEP', 15),

    // آخر ساعة (باليوم السابق للرحلة) يقدر الطالب فيها يعدّل أو يلغي (لميزة الطلبات لاحقاً)
    'modify_cutoff_time' => env('TRANSPORT_MODIFY_CUTOFF', '18:00'),

    // أقصى عدد أيام قدّام يقدر الطالب يحجز فيها
    'booking_window_days' => (int) env('TRANSPORT_BOOKING_WINDOW_DAYS', 14),
];