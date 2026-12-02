<?php

namespace App\Http\Controllers;

use App\Http\Requests\Authentication\LoginRequest;
use Illuminate\Http\JsonResponse;
use App\Services\AuthService;

class AuthController extends Controller
{
    public function login(LoginRequest $request): JsonResponse
    {
        $service = new AuthService($request->validated(), $request->session());

        $response = $service->tryToLogin();

        return response()->json([
            $response,
        ], 200);
    }
}
