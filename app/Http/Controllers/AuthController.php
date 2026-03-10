<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(
        private AuthService $authService
    ) {}

    public function register(RegisterRequest $request): JsonResponse
    {
        $result = $this->authService->register($request->validated());

        return response()->json([
            'user' => $result['user']->toArray(),
            'token' => $result['token'],
        ], 201);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $result = $this->authService->login(
            $request->input('email'),
            $request->input('password')
        );

        return response()->json([
            'user' => $result['user']->toArray(),
            'token' => $result['token'],
        ], 200);
    }

    public function logout(Request $request): JsonResponse
    {
        $this->authService->logout($request->user()->id);

        return response()->json(null, 204);
    }

    public function me(Request $request): JsonResponse
    {
        // Convert User model to array for consistent response format
        $user = $request->user();
        
        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'created_at' => $user->created_at->format('Y-m-d\TH:i:s.u\Z'),
            'updated_at' => $user->updated_at->format('Y-m-d\TH:i:s.u\Z'),
            'deleted_at' => $user->deleted_at?->format('Y-m-d\TH:i:s.u\Z'),
        ], 200);
    }
}
