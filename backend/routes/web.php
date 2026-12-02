<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EstudianteController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::view('/panel', 'panel')->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/estudiantes', [EstudianteController::class, 'index'])
        ->name('estudiantes.index');

    Route::get('/estudiantes/crear', [EstudianteController::class, 'create'])
        ->name('estudiantes.create');

    Route::post('/estudiantes', [EstudianteController::class, 'store'])
        ->name('estudiantes.store');
    
    Route::get('/estudiantes/{id}/editar', [EstudianteController::class, 'edit'])
    ->whereNumber('id')
    ->name('estudiantes.edit');

    Route::put('/estudiantes/{id}', [EstudianteController::class, 'update'])
    ->whereNumber('id')
    ->name('estudiantes.update');

    Route::delete('/estudiantes/{id}', [EstudianteController::class, 'destroy'])
    ->whereNumber('id')
    ->name('estudiantes.destroy');
});