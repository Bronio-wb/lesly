<!DOCTYPE html>
<html lang="es">
<head>
    @vite('resources/css/auth.css')
    <meta charset="UTF-8">
    <title>Registro</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <img src="{{ asset('img/logo.png') }}" alt="Logo" class="logo">
            <div class="tab-buttons">
                <a href="{{ route('login') }}" class="tab-btn">Iniciar sesión</a>
                <a href="{{ route('register') }}" class="tab-btn active">Registrarse</a>
            </div>
            @if($errors->any())
                <div class="alert">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif
            <form method="POST" action="{{ route('register') }}" class="auth-form">
                @csrf
                <label for="username">Usuario</label>
                <input type="text" name="username" required>
                <label for="nombre">Nombre</label>
                <input type="text" name="nombre" required>
                <label for="apellido">Apellido</label>
                <input type="text" name="apellido" required>
                <label for="email">Correo electrónico</label>
                <input type="email" name="email" required>
                <label for="password">Contraseña</label>
                <input type="password" name="password" required>
                <label for="password_confirmation">Confirmar contraseña</label>
                <input type="password" name="password_confirmation" required>
                <button type="submit" class="btn-green">Registrarse</button>
            </form>
        </div>
    </div>
</body>
</html>