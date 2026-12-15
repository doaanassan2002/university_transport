<?php

namespace App\Enums;

// أسماء الأدوار فقط (المخزّنة بجدول roles تبع Spatie)
enum UserRole: string
{
    case Student = 'student';
    case Supervisor = 'supervisor';
}