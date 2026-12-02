<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar estudiante</title>
</head>
<body>
    <main>
        <h1>Registrar estudiante</h1>

        @if ($errors->any())
            <ul role="alert">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form method="POST" action="{{ route('estudiantes.store') }}">
            @csrf

            <p>
                <label for="dni">DNI (13 dígitos)</label>
                <input id="dni" name="dni" type="text" inputmode="numeric"
                       pattern="[0-9]{13}" maxlength="13"
                       value="{{ old('dni') }}" required>
            </p>

            <p>
                <label for="nombre">Nombre</label>
                <input id="nombre" name="nombre" type="text" maxlength="100"
                       value="{{ old('nombre') }}" required>
            </p>

            <p>
                <label for="fecha_nacimiento">Fecha de nacimiento</label>
                <input id="fecha_nacimiento" name="fecha_nacimiento" type="date"
                       value="{{ old('fecha_nacimiento') }}" required>
            </p>

            <button type="submit">Guardar estudiante</button>
            <a href="{{ route('estudiantes.index') }}">Cancelar</a>
        </form>
    </main>
</body>
</html>