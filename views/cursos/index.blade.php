<!-- resources/views/cursos/index.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Cursos</title>
</head>
<body>
    <h1>Lista de Cursos</h1>
    <a href="{{ route('cursos.create') }}">Nuevo Curso</a>
    <ul>
    @foreach($cursos as $curso)
        <li>
            {{ $curso->titulo }} | {{ $curso->nivel }} | {{ $curso->descripcion }}
            <a href="{{ route('cursos.edit', $curso) }}">Editar</a>
            <form action="{{ route('cursos.destroy', $curso) }}" method="POST" style="display:inline">
                @csrf  @method('DELETE')
                <button type="submit">Eliminar</button>
            </form>
        </li>
    @endforeach
    </ul>
    <a href="/">Inicio</a>
</body>
</html>