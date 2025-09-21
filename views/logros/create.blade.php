<!DOCTYPE html>
<html>
<head>
    <title>Agregar Logro</title>
</head>
<body>
    <h1>Agregar Logro</h1>
    <form action="{{ route('logros.store') }}" method="POST">
        @csrf
        <label>Título:</label>
        <input type="text" name="titulo" required><br><br>
        <label>Descripción:</label>
        <textarea name="descripcion"></textarea><br><br>
        <label>Criterios:</label>
        <textarea name="criterios" required></textarea><br><br>
        <label>ID Lenguaje:</label>
        <input type="number" name="language_id" required><br><br>
        <button type="submit">Guardar</button>
    </form>
    <br>
    <a href="{{ route('logros.index') }}">Volver a la lista</a>
</body>
</html>