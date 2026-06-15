<?php

use Illuminate\Support\Facades\Route;
use Src\Reservas\Infrastructure\Http\Controllers\ReservaController;

Route::post('/login',    [\App\Http\Controllers\Auth\AuthController::class, 'login']);
Route::post('/register', [\App\Http\Controllers\Auth\AuthController::class, 'register']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', fn() => response()->json(['data' => auth()->user()]));
    Route::post('/logout', [\App\Http\Controllers\Auth\AuthController::class, 'logout']);

    Route::get('/reservas',                  [ReservaController::class, 'index']);
    Route::post('/reservas',                 [ReservaController::class, 'store']);
    Route::get('/reservas/{id}',             [ReservaController::class, 'show']);
    Route::patch('/reservas/{id}/cancelar',  [ReservaController::class, 'cancelar']);
    Route::patch('/reservas/{id}/confirmar', [ReservaController::class, 'confirmar']);
});
