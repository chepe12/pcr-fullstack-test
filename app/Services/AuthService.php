<?php

namespace App\Services;

use App\Models\User;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class AuthService
{
    use ApiResponseTrait;

    public function login(array $credentials): JsonResponse
    {
        if (!Auth::attempt($credentials)) {
            return $this->errorResponse(
                'Las credenciales son incorrectas.',
                401
            );
        }

        /** @var User $user */
        $user = Auth::user();

        $token = $user->createToken('api-token')->plainTextToken;

        return $this->successResponse([
            'user' => $user,
            'token' => $token,
        ], 'Inicio de sesión exitoso.');
    }

    public function logout(User $user): JsonResponse
    {
        $user->currentAccessToken()->delete();

        return $this->successResponse(
            null,
            'Sesión cerrada correctamente.'
        );
    }

    public function me(User $user)
    {
        return $this->successResponse(
            $user,
            'Usuario autenticado.'
        );
    }
}
