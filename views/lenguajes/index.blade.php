
<!DOCTYPE html>
<html>
<head>
    <title>Lenguajes</title>
</head>
<body>
    <h1>Lista de Lenguajes</h1>
    <a href="{{ route('lenguajes.create') }}">Nuevo Lenguaje</a>
    <ul>
    @foreach($lenguajes as $len)
        <li>
            {{ $len->nombre }} - {{ $len->descripcion }}
            <a href="{{ route('lenguajes.edit', $len) }}">Editar</a>
            <form action="{{ route('lenguajes.destroy', $len) }}" method="POST" style="display:inline">
                @csrf  @method('DELETE')
                <button type="submit">Eliminar</button>
            </form>
        </li>
    @endforeach
    </ul>
    <a href="/">Inicio</a>
</body>
</html>