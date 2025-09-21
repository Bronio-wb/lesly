<!DOCTYPE html>
<html>
<head>
    <title>Desafíos</title>
</head>
<body>
    <h1>Lista de Desafíos</h1>
    <a href="{{ route('desafios.create') }}">Nuevo Desafío</a>
    <ul>
    @foreach($desafios as $desafio)
        <li>
            {{ $desafio->titulo }} |
            Dificultad: {{ $desafio->dificultad }} |
            Curso: {{ $desafio->curso->titulo ?? 'Sin curso' }} |
            Lenguaje: {{ $desafio->lenguaje->nombre ?? 'Sin lenguaje' }}
            <a href="{{ route('desafios.edit', $desafio) }}">Editar</a>
            <form action="{{ route('desafios.destroy', $desafio) }}" method="POST" style="display:inline">
                @csrf  @method('DELETE')
                <button type="submit">Eliminar</button>
            </form>
        </li>
    @endforeach
    </ul>
    <a href="/">Inicio</a>
</body>
</html>
