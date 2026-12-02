<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar sesión | Registro de estudiantes</title>
</head>
<body>
    <main>
        <h1>Iniciar sesión</h1>

        <form method="POST" action="{{ route('login.store') }}">
            @csrf

            <p>
                <label for="email">Correo electrónico</label>
                <input id="email" name="email" type="email"
                       value="{{ old('email') }}" autocomplete="username" required>
                @error('email')
                    <span role="alert">{{ $message }}</span>
                @enderror
            </p>

            <p>
                <label for="password">Contraseña</label>
                <input id="password" name="password" type="password"
                       autocomplete="current-password" required>
                @error('password')
                    <span role="alert">{{ $message }}</span>
                @enderror
            </p>

            <button type="submit">Entrar</button>
        </form>
    </main>
</body>
</html>