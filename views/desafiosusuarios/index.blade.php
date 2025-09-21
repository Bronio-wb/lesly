<!DOCTYPE html>
<html>
<head>
    <title>Desafíos de Usuarios</title>
</head>
<body>
    <h1>Lista de Desafíos de Usuarios</h1>
    <a href="{{ route('desafiosusuarios.create') }}">Nuevo Desafío Usuario</a>
    <ul>
    @foreach($desafiosusuarios as $item)
        <li>
            Usuario: {{ $item->usuario->username ?? 'Sin usuario' }} |
            Desafío: {{ $item->desafio->titulo ?? 'Sin desafío' }} |
            Estado: {{ $item->estado }} |
            Puntaje: {{ $item->puntaje }}
            <a href="{{ route('desafiosusuarios.edit', $item) }}">Editar</a>
            <form action="{{ route('desafiosusuarios.destroy', $item) }}" method="POST" style="display:inline">
                @csrf  @method('DELETE')
                <button type="submit">Eliminar</button>
            </form>
        </li>
    @endforeach
    </ul>
    <a href="/">Inicio</a>
</body>
</html>