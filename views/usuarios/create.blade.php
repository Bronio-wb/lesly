<!-- resources/views/usuarios/create.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Agregar Usuario</title>
</head>
<body>
    <h1>Agregar Usuario</h1>
    <form action="{{ route('usuarios.store') }}" method="POST">
        @csrf
        <label>Username:</label>
        <input type="text" name="username" required><br><br>
        <label>Nombre:</label>
        <input type="text" name="nombre"><br><br>
        <label>Apellido:</label>
        <input type="text" name="apellido"><br><br>
        <label>Email:</label>
        <input type="email" name="email" required><br><br>
        <label>Password (hash):</label>
        <input type="text" name="password_hash" required><br><br>
        <label>Rol:</label>
        <select name="rol" required>
            <option value="admin">Admin</option>
            <option value="estudiante">Estudiante</option>
            <option value="desarrollador">Desarrollador</option>
        </select><br><br>
        <label>Estado:</label>
        <input type="checkbox" name="estado" value="1" checked><br><br>
        <label>Activo:</label>
        <input type="checkbox" name="activo" value="1" checked><br><br>
        <label>Racha:</label>
        <input type="number" name="racha" value="0"><br><br>
        <button type="submit">Guardar</button>
    </form>
    <br>
    <a href="{{ route('usuarios.index') }}">Volver a la lista</a>
</body>
</html>