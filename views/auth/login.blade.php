<!DOCTYPE html>
<html lang="es">
<head>
    @vite('resources/css/auth.css')
    <meta charset="UTF-8">
    <title>Iniciar sesión</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <img src="{{ asset('img/logo.png') }}" alt="Logo" class="logo">
            <div class="tab-buttons">
                <a href="{{ route('login') }}" class="tab-btn active">Iniciar sesión</a>
                <a href="{{ route('register') }}" class="tab-btn">Registrarse</a>
            </div>
            @if($errors->any())
                <div class="alert">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif
            <form method="POST" action="{{ route('login') }}" class="auth-form">
                @csrf
                <label for="email">Correo electrónico</label>
                <input type="email" name="email" placeholder="ejemplo@tudominio.com" required>
                <label for="password">Contraseña</label>
                <input type="password" name="password" placeholder="Tu contraseña" required>
                <button type="submit" class="btn-green">Ingresar</button>
            </form>
        </div>
    </div>
</body>
</html>