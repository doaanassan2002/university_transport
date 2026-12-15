<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

// ينشئ حساب المشرف الأول. القيم من .env حتى ما تنكتب كلمة المرور بالكود:
// SUPERVISOR_EMAIL=...  SUPERVISOR_PASSWORD=...
class SupervisorSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => env('SUPERVISOR_EMAIL', 'supervisor@example.com')],
            [
                'name' => 'مشرف النقل',
                'university_number' => '0000',
                'phone' => '0900000000',
                'password' => env('SUPERVISOR_PASSWORD', 'ChangeMe123'),
            ]
        );

        $user->assignRole(UserRole::Supervisor->value);
    }
}