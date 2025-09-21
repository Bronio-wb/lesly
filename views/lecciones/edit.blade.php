<!-- resources/views/lecciones/edit.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Editar Lección</title>
</head>
<body>
    <h1>Editar Lección</h1>
    <form action="{{ route('lecciones.update', $leccione->lesson_id) }}" method="POST">
        @csrf
        @method('PUT')
        <label>Curso ID:</label>
        <input type="number" name="course_id" value="{{ $leccione->course_id }}" required><br><br>
        <label>Título:</label>
        <input type="text" name="titulo" value="{{ $leccione->titulo }}" required><br><br>
        <label>Contenido:</label>
        <textarea name="contenido">{{ $leccione->contenido }}</textarea><br><br>
        <label>Orden:</label>
        <input type="number" name="orden" value="{{ $leccione->orden }}" min="1" required><br><br>
        <label>Estado:</label>
        <select name="estado">
            <option value="pendiente" {{ $leccione->estado == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
            <option value="aprobada" {{ $leccione->estado == 'aprobada' ? 'selected' : '' }}>Aprobada</option>
            <option value="rechazada" {{ $leccione->estado == 'rechazada' ? 'selected' : '' }}>Rechazada</option>
        </select><br><br>
        <button type="submit">Actualizar</button>
    </form>
    <br>
    <a href="{{ route('lecciones.index') }}">Volver a la lista</a>
</body>
</html>