<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de estudiantes</title>
</head>
<body>
    <main>
        <h1>Listado de estudiantes</h1>
        <p><a href="{{ route('dashboard') }}">Volver al panel</a></p>

        <p><a href="{{ route('estudiantes.create') }}">Registrar estudiante</a></p>

        @if (session('exito'))
            <p role="status">{{ session('exito') }}</p>
        @endif

        <table>
            <thead>
                <tr>
                    <th scope="col">DNI</th>
                    <th scope="col">Nombre</th>
                    <th scope="col">Fecha de nacimiento</th>
                    <th scope="col">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($estudiantes as $estudiante)
                    <tr>
                        <td>{{ $estudiante->dni }}</td>
                        <td>{{ $estudiante->nombre }}</td>
                        <td>{{ $estudiante->fecha_nacimiento }}</td>
                        <td>
                            <a href="{{ route('estudiantes.edit', $estudiante->id) }}">Editar</a>

                            <form method="POST"
                                 action="{{ route('estudiantes.destroy', $estudiante->id) }}"
                                 onsubmit="return confirm('¿Eliminar este estudiante? Esta acción es definitiva.');">
                             @csrf
                                @method('DELETE')

                            <button type="submit">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">Todavía no hay estudiantes registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </main>
</body>
</html>