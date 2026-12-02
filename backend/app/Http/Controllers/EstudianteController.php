<?php

namespace App\Http\Controllers;

use App\Models\Estudiante;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EstudianteController extends Controller
{
    public function index(): View
    {
        $estudiantes = Estudiante::query()->orderBy('id')->get();

        return view('estudiantes.index', ['estudiantes' => $estudiantes]);
    }

    public function create(): View
{
    return view('estudiantes.create');
}

public function store(Request $request): RedirectResponse
{
    $datos = $request->validate([
        'dni' => ['required', 'regex:/^[0-9]{13}$/', 'unique:estudiantes,dni'],
        'nombre' => ['required', 'string', 'max:100'],
        'fecha_nacimiento' => ['required', 'date', 'before_or_equal:today'],
    ], [
        'dni.regex' => 'El DNI debe tener exactamente 13 dígitos.',
        'dni.unique' => 'Ya existe un estudiante con ese DNI.',
        'fecha_nacimiento.before_or_equal' => 'La fecha de nacimiento no puede ser futura.',
    ]);

    $estudiante = new Estudiante();
    $estudiante->dni = $datos['dni'];
    $estudiante->nombre = $datos['nombre'];
    $estudiante->fecha_nacimiento = $datos['fecha_nacimiento'];
    $estudiante->save();

    return redirect()->route('estudiantes.index')
        ->with('exito', 'Estudiante registrado correctamente.');
}
}