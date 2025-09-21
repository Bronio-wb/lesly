<!-- resources/views/progresousuarios/edit.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Editar Progreso Usuario</title>
</head>
<body>
    <h1>Editar Progreso Usuario</h1>
    <form action="{{ route('progresousuarios.update', $progresousuario->progress_id) }}" method="POST">
        @csrf
        @method('PUT')
        <label>ID Usuario:</label>
        <input type="number" name="user_id" value="{{ $progresousuario->user_id }}" required><br><br>
        <label>ID Lección:</label>
        <input type="number" name="lesson_id" value="{{ $progresousuario->lesson_id }}" required><br><br>
        <label>Estado:</label>
        <select name="estado" required>
            <option value="en_progreso" {{ $progresousuario->estado == 'en_progreso' ? 'selected' : '' }}>En Progreso</option>
            <option value="completado" {{ $progresousuario->estado == 'completado' ? 'selected' : '' }}>Completado</option>
        </select><br><br>
        <label>Completado en (opcional):</label>
        <input type="datetime-local" name="completado_en" value="{{ $progresousuario->completado_en ? \Illuminate\Support\Str::replace(' ', 'T', $progresousuario->completado_en) : '' }}"><br><br>
        <label>Puntaje (opcional):</label>
        <input type="number" name="puntaje" min="0" max="100" step="0.1" value="{{ $progresousuario->puntaje }}"><br><br>
        <button type="submit">Actualizar</button>
    </form>
    <br>
    <a href="{{ route('progresousuarios.index') }}">Volver a la lista</a>
</body>
</html>