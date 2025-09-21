<!-- resources/views/cursos/create.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Agregar Curso</title>
</head>
<body>
    <h1>Agregar Curso</h1>
    <form action="{{ route('cursos.store') }}" method="POST">
        @csrf
        <label>Título:</label>
        <input type="text" name="titulo" required><br><br>
        <label>Descripción:</label>
        <textarea name="descripcion"></textarea><br><br>
        <label>Nivel:</label>
        <select name="nivel" required>
            <option value="principiante">Principiante</option>
            <option value="intermedio">Intermedio</option>
            <option value="avanzado">Avanzado</option>
        </select><br><br>
        <label>ID del Lenguaje:</label>
        <input type="number" name="language_id" required><br><br>
        <label>ID de Categoría:</label>
        <input type="number" name="category_id" required><br><br>
        <label>ID del Creador:</label>
        <input type="number" name="creado_por" required><br><br>
        <label>Estado:</label>
        <input type="checkbox" name="estado" value="1" checked><br><br>
        <button type="submit">Guardar</button>
    </form>
    <br>
    <a href="{{ route('cursos.index') }}">Volver a la lista</a>
</body>
</html>