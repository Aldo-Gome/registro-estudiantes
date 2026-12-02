<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Estudiante;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class EstudianteController extends Controller
{
    public function index(): JsonResponse
    {
        $estudiantes = Estudiante::query()
            ->orderBy('id')
            ->get(['id', 'dni', 'nombre', 'fecha_nacimiento']);

        return response()->json($estudiantes);
    }

    public function show(int $id): JsonResponse
    {
        $estudiante = Estudiante::query()->findOrFail(
         $id,
            ['id', 'dni', 'nombre', 'fecha_nacimiento']
        );

    return response()->json($estudiante);
    }

    public function store(Request $request): JsonResponse
{
    $datos = $this->validarEstudiante($request);

    $estudiante = new Estudiante();
    $estudiante->dni = $datos['dni'];
    $estudiante->nombre = $datos['nombre'];
    $estudiante->fecha_nacimiento = $datos['fecha_nacimiento'];
    $estudiante->save();

    return response()->json(
        $estudiante->only(['id', 'dni', 'nombre', 'fecha_nacimiento']),
        201
    );
}

public function update(Request $request, int $id): JsonResponse
{
    $estudiante = Estudiante::findOrFail($id);
    $datos = $this->validarEstudiante($request, $estudiante);

    $estudiante->dni = $datos['dni'];
    $estudiante->nombre = $datos['nombre'];
    $estudiante->fecha_nacimiento = $datos['fecha_nacimiento'];
    $estudiante->save();

    return response()->json(
        $estudiante->only(['id', 'dni', 'nombre', 'fecha_nacimiento'])
    );
}

public function destroy(int $id): Response
{
    $estudiante = Estudiante::findOrFail($id);
    $estudiante->delete();

    return response()->noContent();
}

private function validarEstudiante(
    Request $request,
    ?Estudiante $estudiante = null
): array {
    $dniUnico = Rule::unique('estudiantes', 'dni');

    if ($estudiante !== null) {
        $dniUnico->ignore($estudiante);
    }

    return $request->validate([
        'dni' => ['required', 'string', 'regex:/^[0-9]{13}$/', $dniUnico],
        'nombre' => ['required', 'string', 'max:100'],
        'fecha_nacimiento' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
    ], [
        'dni.regex' => 'El DNI debe tener exactamente 13 dígitos.',
        'dni.unique' => 'Ya existe un estudiante con ese DNI.',
        'fecha_nacimiento.date_format' => 'Usa el formato AAAA-MM-DD.',
        'fecha_nacimiento.before_or_equal' => 'La fecha de nacimiento no puede ser futura.',
    ]);
}
}