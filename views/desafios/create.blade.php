<!-- resources/views/desafios/create.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Agregar Desafío</title>
</head>
<body>
    <h1>Agregar Desafío</h1>
    <form action="{{ route('desafios.store') }}" method="POST">
        @csrf
        <label>Curso ID:</label>
        <input type="number" name="course_id"><br><br>
        <label>Lenguaje ID:</label>
        <input type="number" name="language_id"><br><br>
        <label>Título:</label>
        <input type="text" name="titulo" required><br><br>
        <label>Descripción:</label>
        <textarea name="descripcion"></textarea><br><br>
        <label>Dificultad:</label>
        <select name="dificultad" required>
            <option value="facil">Fácil</option>
            <option value="medio">Medio</option>
            <option value="dificil">Difícil</option>
        </select><br><br>
        <label>Solución:</label>
        <textarea name="solucion"></textarea><br><br>
        <button type="submit">Guardar</button>
    </form>
    <br>
    <a href="{{ route('desafios.index') }}">Volver a la lista</a>
</body>
</html>