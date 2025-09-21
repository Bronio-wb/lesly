<!DOCTYPE html>
<html>
<head>
    <title>Editar Logro</title>
</head>
<body>
    <h1>Editar Logro</h1>
    <form action="{{ route('logros.update', $logro->achievement_id) }}" method="POST">
        @csrf
        @method('PUT')
        <label>Título:</label>
        <input type="text" name="titulo" value="{{ $logro->titulo }}" required><br><br>
        <label>Descripción:</label>
        <textarea name="descripcion">{{ $logro->descripcion }}</textarea><br><br>
        <label>Criterios:</label>
        <textarea name="criterios" required>{{ $logro->criterios }}</textarea><br><br>
        <label>ID Lenguaje:</label>
        <input type="number" name="language_id" value="{{ $logro->language_id }}" required><br><br>
        <button type="submit">Actualizar</button>
    </form>
    <br>
    <a href="{{ route('logros.index') }}">Volver a la lista</a>
</body>
</html>