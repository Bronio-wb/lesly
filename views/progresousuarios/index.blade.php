<!DOCTYPE html>
<html>
<head>
    <title>Progreso de Usuarios</title>
</head>
<body>
    <h1>Lista de Progreso de Usuarios</h1>
    <a href="{{ route('progresousuarios.create') }}">Nuevo Progreso</a>
    <ul>
    @foreach($progresos as $progreso)
        <li>
            Usuario ID: {{ $progreso->user_id }} |
            Lección: {{ $progreso->leccion->titulo ?? 'Sin lección' }} |
            Estado: {{ $progreso->estado }} |
            Puntaje: {{ $progreso->puntaje }}
            <a href="{{ route('progresousuarios.edit', $progreso) }}">Editar</a>
            <form action="{{ route('progresousuarios.destroy', $progreso) }}" method="POST" style="display:inline">
                @csrf  @method('DELETE')
                <button type="submit">Eliminar</button>
            </form>
        </li>
    @endforeach
    </ul>
    <a href="/">Inicio</a>
</body>
</html>