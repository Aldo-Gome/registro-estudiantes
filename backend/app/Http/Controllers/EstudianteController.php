<?php

namespace App\Http\Controllers;

use App\Models\Estudiante;
use Illuminate\View\View;

class EstudianteController extends Controller
{
    public function index(): View
    {
        $estudiantes = Estudiante::query()->orderBy('id')->get();

        return view('estudiantes.index', ['estudiantes' => $estudiantes]);
    }
}