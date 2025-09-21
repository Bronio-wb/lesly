<!-- resources/views/lecciones/create.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Agregar Lección</title>
</head>
<body>
    <h1>Agregar Lección</h1>
    <form action="{{ route('lecciones.store') }}" method="POST">
        @csrf
        <label>Curso ID:</label>
        <input type="number" name="course_id" required><br><br>
        <label>Título:</label>
        <input type="text" name="titulo" required><br><br>
        <label>Contenido:</label>
        <textarea name="contenido"></textarea><br><br>
        <label>Orden:</label>
        <input type="number" name="orden" min="1" required><br><br>
        <label>Estado:</label>
        <select name="estado">
            <option value="pendiente">Pendiente</option>
            <option value="aprobada">Aprobada</option>
            <option value="rechazada">Rechazada</option>
        </select><br><br>
        <button type="submit">Guardar</button>
    </form>
    <br>
    <a href="{{ route('lecciones.index') }}">Volver a la lista</a>
</body>
</html>