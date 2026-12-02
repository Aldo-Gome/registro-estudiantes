<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel | Registro de estudiantes</title>
</head>
<body>
    <main>
        <h1>Registro de estudiantes</h1>
        <p>Bienvenido, {{ auth()->user()->name }}.</p>

        <p><a href="{{ route('estudiantes.index') }}">Ver estudiantes</a></p>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Cerrar sesión</button>
        </form>
    </main>
</body>
</html>