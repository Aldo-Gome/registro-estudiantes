<?php

use Illuminate\Http\Request;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EstudianteController;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:10,1');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/estudiantes', [EstudianteController::class, 'index']);

    Route::get('/estudiantes/{id}', [EstudianteController::class, 'show'])
        ->whereNumber('id');

    Route::post('/estudiantes', [EstudianteController::class, 'store']);

    Route::put('/estudiantes/{id}', [EstudianteController::class, 'update'])
        ->whereNumber('id');

    Route::delete('/estudiantes/{id}', [EstudianteController::class, 'destroy'])
        ->whereNumber('id');

    Route::post('/logout', [AuthController::class, 'logout']);
});
