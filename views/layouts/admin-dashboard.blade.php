<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Administrador</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    {{-- Si usas Vite: @vite('resources/css/dashboard.css') --}}
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @yield('extra-head')
</head>
<body>
<div class="dashboard-container">
    <aside class="sidebar">
        <div class="sidebar-logo">
            <img src="{{ asset('img/fox-logo.png') }}" alt="Logo" />
        </div>
        <div class="sidebar-title">Administrador</div>
        <nav class="sidebar-nav">
            <a href="{{ route('admin.usuarios') }}">Usuarios</a>
            <a href="{{ route('admin.estadisticas') }}">Estadísticas</a>
            <a href="{{ route('admin.funciones') }}">Funciones</a>
            <a href="{{ route('admin.contenido') }}">Contenido</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn">Cerrar sesión</button>
            </form>
        </nav>
    </aside>
    <main class="dashboard-main">
        @yield('content')
    </main>
</div>
</body>
</html>