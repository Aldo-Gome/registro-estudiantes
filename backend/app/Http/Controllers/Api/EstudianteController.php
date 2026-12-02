<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Estudiante;
use Illuminate\Http\JsonResponse;

class EstudianteController extends Controller
{
    public function index(): JsonResponse
    {
        $estudiantes = Estudiante::query()
            ->orderBy('id')
            ->get(['id', 'dni', 'nombre', 'fecha_nacimiento']);

        return response()->json($estudiantes);
    }
}