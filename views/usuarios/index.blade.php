<!-- resources/views/usuarios/index.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Usuarios</title>
</head>
<body>
    <h1>Lista de Usuarios</h1>
    <a href="{{ route('usuarios.create') }}">Nuevo Usuario</a>
    <ul>
    @foreach($usuarios as $usu)
        <li>
            {{ $usu->username }} | {{ $usu->email }} | {{ $usu->rol }}
            <a href="{{ route('usuarios.edit', $usu) }}">Editar</a>
            <form action="{{ route('usuarios.destroy', $usu) }}" method="POST" style="display:inline">
                @csrf  @method('DELETE')
                <button type="submit">Eliminar</button>
            </form>
        </li>
    @endforeach
    </ul>
    <a href="/">Inicio</a>
</body>
</html>