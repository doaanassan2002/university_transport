<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
// use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(private readonly AuthService $auth)
    {
    }

    public function register(RegisterRequest $request): JsonResponse
    {
        [$user, $token] = $this->auth->registerStudent($request->validated());

        return $this->authResponse($user->load('roles'), $token, 201);
    }

    public function studentLogin(LoginRequest $request): JsonResponse
    {
        return $this->login($request, UserRole::Student);
    }

    public function supervisorLogin(LoginRequest $request): JsonResponse
    {
        return $this->login($request, UserRole::Supervisor);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'تم تسجيل الخروج']);
    }

    private function login(LoginRequest $request, UserRole $role): JsonResponse
    {
        [$user, $token] = $this->auth->login(
            $request->validated('login'),
            $request->validated('password'),
            $role,
        );

        return $this->authResponse($user, $token);
    }

    private function authResponse($user, string $token, int $status = 200): JsonResponse
    {
        return response()->json([
            'data' => [
                'user' => new UserResource($user),
                'token' => $token,
            ],
        ], $status);
    }
}