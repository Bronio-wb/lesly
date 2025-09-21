<!DOCTYPE html>
<html>
<head>
    <title>Logros</title>
</head>
<body>
    <h1>Lista de Logros</h1>
    <a href="{{ route('logros.create') }}">Nuevo Logro</a>
    <ul>
    @foreach($logros as $logro)
        <li>
            {{ $logro->titulo }} |
            Lenguaje: {{ $logro->lenguaje->nombre ?? 'Sin lenguaje' }} |
            Criterios: {{ $logro->criterios }}
            <a href="{{ route('logros.edit', $logro) }}">Editar</a>
            <form action="{{ route('logros.destroy', $logro) }}" method="POST" style="display:inline">
                @csrf  @method('DELETE')
                <button type="submit">Eliminar</button>
            </form>
        </li>
    @endforeach
    </ul>
    <a href="/">Inicio</a>
</body>
</html>