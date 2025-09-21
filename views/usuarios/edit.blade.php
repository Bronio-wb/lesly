<!-- resources/views/usuarios/edit.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Editar Usuario</title>
</head>
<body>
    <h1>Editar Usuario</h1>
    <form action="{{ route('usuarios.update', $usuario->user_id) }}" method="POST">
        @csrf
        @method('PUT')
        <label>Username:</label>
        <input type="text" name="username" value="{{ $usuario->username }}" required><br><br>
        <label>Nombre:</label>
        <input type="text" name="nombre" value="{{ $usuario->nombre }}"><br><br>
        <label>Apellido:</label>
        <input type="text" name="apellido" value="{{ $usuario->apellido }}"><br><br>
        <label>Email:</label>
        <input type="email" name="email" value="{{ $usuario->email }}" required><br><br>
        <label>Password (hash):</label>
        <input type="text" name="password_hash" value="{{ $usuario->password_hash }}" required><br><br>
        <label>Rol:</label>
        <select name="rol" required>
            <option value="admin" {{ $usuario->rol == 'admin' ? 'selected' : '' }}>Admin</option>
            <option value="estudiante" {{ $usuario->rol == 'estudiante' ? 'selected' : '' }}>Estudiante</option>
            <option value="desarrollador" {{ $usuario->rol == 'desarrollador' ? 'selected' : '' }}>Desarrollador</option>
        </select><br><br>
        <label>Estado:</label>
        <input type="checkbox" name="estado" value="1" {{ $usuario->estado ? 'checked' : '' }}><br><br>
        <label>Activo:</label>
        <input type="checkbox" name="activo" value="1" {{ $usuario->activo ? 'checked' : '' }}><br><br>
        <label>Racha:</label>
        <input type="number" name="racha" value="{{ $usuario->racha }}"><br><br>
        <button type="submit">Actualizar</button>
    </form>
    <br>
    <a href="{{ route('usuarios.index') }}">Volver a la lista</a>
</body>
</html>