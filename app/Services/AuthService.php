<?php

namespace App\Services;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService
{
    /**
     * تسجيل طالب جديد. الدور ثابت بالكود، ما بييجي من الـ request.
     *
     * @return array{0: User, 1: string}
     */
    public function registerStudent(array $data): array
    {
        $user = User::create($data);
        $user->assignRole(UserRole::Student->value);

        return [$user, $this->issueToken($user, UserRole::Student)];
    }

    /**
     * تسجيل دخول مرتبط بدور معيّن (كل تطبيق بينادي endpoint الدور الخاص فيه).
     *
     * @return array{0: User, 1: string}
     */
    public function login(string $login, string $password, UserRole $role): array
    {
        $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'university_number';

        $user = User::with('roles')->where($field, $login)->first();

        // نفس رسالة الخطأ بكل الحالات حتى ما نكشف إذا الحساب موجود أو لأ
        if (! $user || ! Hash::check($password, $user->password) || ! $user->hasRole($role->value)) {
            throw ValidationException::withMessages([
                'login' => ['بيانات الدخول غير صحيحة'],
            ]);
        }

        return [$user, $this->issueToken($user, $role)];
    }

    private function issueToken(User $user, UserRole $role): string
    {
        return $user->createToken($role->value . '-app')->plainTextToken;
    }
}