<?php

namespace App\Http\Controllers;

use App\Http\Requests\Authentication\LoginRequest;
use Illuminate\Http\JsonResponse;
use App\Services\AuthService;

class AuthController extends Controller
{
    protected AuthService $service;

    public function __construct()
    {
        $this->service = new AuthService();
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $response = $this->service->authenticate($request->validated());

        $request->session()->regenerate();

        return response()->json([
            $response,
        ], 200);
    }
}
