<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Services\AuthService;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(
        protected AuthService $authService
    ) {}

    public function login(LoginRequest $request)
    {
        return $this->authService->login(
            $request->validated()
        );
    }

    public function logout(Request $request)
    {
        return $this->authService->logout(
            $request->user()
        );
    }

    public function me(Request $request)
    {
        return $this->authService->me(
            $request->user()
        );
    }
}
