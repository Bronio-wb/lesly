<!-- resources/views/cursos/edit.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Editar Curso</title>
</head>
<body>
    <h1>Editar Curso</h1>
    <form action="{{ route('cursos.update', $curso->course_id) }}" method="POST">
        @csrf
        @method('PUT')
        <label>Título:</label>
        <input type="text" name="titulo" value="{{ $curso->titulo }}" required><br><br>
        <label>Descripción:</label>
        <textarea name="descripcion">{{ $curso->descripcion }}</textarea><br><br>
        <label>Nivel:</label>
        <select name="nivel" required>
            <option value="principiante" {{ $curso->nivel == 'principiante' ? 'selected' : '' }}>Principiante</option>
            <option value="intermedio" {{ $curso->nivel == 'intermedio' ? 'selected' : '' }}>Intermedio</option>
            <option value="avanzado" {{ $curso->nivel == 'avanzado' ? 'selected' : '' }}>Avanzado</option>
        </select><br><br>
        <label>ID del Lenguaje:</label>
        <input type="number" name="language_id" value="{{ $curso->language_id }}" required><br><br>
        <label>ID de Categoría:</label>
        <input type="number" name="category_id" value="{{ $curso->category_id }}" required><br><br>
        <label>ID del Creador:</label>
        <input type="number" name="creado_por" value="{{ $curso->creado_por }}" required><br><br>
        <label>Estado:</label>
        <input type="checkbox" name="estado" value="1" {{ $curso->estado ? 'checked' : '' }}><br><br>
        <button type="submit">Actualizar</button>
    </form>
    <br>
    <a href="{{ route('cursos.index') }}">Volver a la lista</a>
</body>
</html>