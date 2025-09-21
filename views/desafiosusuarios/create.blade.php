<!DOCTYPE html>
<html>
<head>
    <title>Agregar Desafío Usuario</title>
</head>
<body>
    <h1>Agregar Desafío Usuario</h1>
    <form action="{{ route('desafiosusuarios.store') }}" method="POST">
        @csrf
        <label>ID Usuario:</label>
        <input type="number" name="user_id" required><br><br>
        <label>ID Desafío:</label>
        <input type="number" name="challenge_id" required><br><br>
        <label>Estado:</label>
        <select name="estado" required>
            <option value="pendiente">Pendiente</option>
            <option value="completado">Completado</option>
            <option value="fallido">Fallido</option>
        </select><br><br>
        <label>Fecha Completado (opcional):</label>
        <input type="datetime-local" name="fecha_completado"><br><br>
        <label>Puntaje (opcional):</label>
        <input type="number" name="puntaje" min="0" max="100" step="0.1"><br><br>
        <button type="submit">Guardar</button>
    </form>
    <br>
    <a href="{{ route('desafiosusuarios.index') }}">Volver a la lista</a>
</body>
</html>