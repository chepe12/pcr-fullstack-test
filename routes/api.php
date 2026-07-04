<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ClienteController;
use App\Http\Controllers\Api\EstadoController;
use App\Http\Controllers\Api\PrioridadController;
use App\Http\Controllers\Api\SolicitudController;

Route::prefix('v1')->group(function () {

    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {

        Route::post('/logout', [AuthController::class, 'logout']);

        Route::get('/me', [AuthController::class, 'me']);

        //Clientes
        Route::get('/clientes', [ClienteController::class, 'index']);
        Route::post('/clientes', [ClienteController::class, 'store']);
        Route::get('/clientes/{id}', [ClienteController::class, 'show']);
        Route::put('/clientes/{id}', [ClienteController::class, 'update']);
        Route::delete('/clientes/{id}', [ClienteController::class, 'destroy']);

        //Prioridades
        Route::get('/prioridades', [PrioridadController::class, 'index']);
        Route::post('/prioridades', [PrioridadController::class, 'store']);
        Route::get('/prioridades/{id}', [PrioridadController::class, 'show']);
        Route::put('/prioridades/{id}', [PrioridadController::class, 'update']);
        Route::delete('/prioridades/{id}', [PrioridadController::class, 'destroy']);

        //Estados
        Route::get('/estados', [EstadoController::class, 'index']);
        Route::post('/estados', [EstadoController::class, 'store']);
        Route::get('/estados/{id}', [EstadoController::class, 'show']);
        Route::put('/estados/{id}', [EstadoController::class, 'update']);
        Route::delete('/estados/{id}', [EstadoController::class, 'destroy']);

        //Solicitudes
        Route::get('/solicitudes', [SolicitudController::class, 'index']);
        Route::post('/solicitudes', [SolicitudController::class, 'store']);
        Route::get('/solicitudes/{id}', [SolicitudController::class, 'show']);
        Route::put('/solicitudes/{id}', [SolicitudController::class, 'update']);
        Route::delete('/solicitudes/{id}', [SolicitudController::class, 'destroy']);
    });
});
