<!DOCTYPE html>
<html>
<head>
    <title>Lecciones</title>
</head>
<body>
    <h1>Lista de Lecciones</h1>
    <a href="{{ route('lecciones.create') }}">Nueva Lección</a>
    <ul>
    @foreach($lecciones as $leccion)
        <li>
            {{ $leccion->titulo }} |
            Curso: {{ $leccion->curso->titulo ?? 'Sin curso' }} |
            Orden: {{ $leccion->orden }}
            <a href="{{ route('lecciones.edit', $leccion) }}">Editar</a>
            <form action="{{ route('lecciones.destroy', $leccion) }}" method="POST" style="display:inline">
                @csrf  @method('DELETE')
                <button type="submit">Eliminar</button>
            </form>
        </li>
    @endforeach
    </ul>
    <a href="/">Inicio</a>
</body>
</html>