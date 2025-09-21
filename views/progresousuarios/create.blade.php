<!-- resources/views/progresousuarios/create.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Agregar Progreso Usuario</title>
</head>
<body>
    <h1>Agregar Progreso Usuario</h1>
    <form action="{{ route('progresousuarios.store') }}" method="POST">
        @csrf
        <label>ID Usuario:</label>
        <input type="number" name="user_id" required><br><br>
        <label>ID Lección:</label>
        <input type="number" name="lesson_id" required><br><br>
        <label>Estado:</label>
        <select name="estado" required>
            <option value="en_progreso">En Progreso</option>
            <option value="completado">Completado</option>
        </select><br><br>
        <label>Completado en (opcional):</label>
        <input type="datetime-local" name="completado_en"><br><br>
        <label>Puntaje (opcional):</label>
        <input type="number" name="puntaje" min="0" max="100" step="0.1"><br><br>
        <button type="submit">Guardar</button>
    </form>
    <br>
    <a href="{{ route('progresousuarios.index') }}">Volver a la lista</a>
</body>
</html>