<!-- resources/views/lenguajes/create.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Agregar Lenguaje</title>
</head>
<body>
    <h1>Agregar Lenguaje</h1>
    <form action="{{ route('lenguajes.store') }}" method="POST">
        @csrf
        <label for="nombre">Nombre:</label>
        <input type="text" name="nombre" id="nombre" required><br><br>

        <label for="descripcion">Descripción:</label>
        <textarea name="descripcion" id="descripcion"></textarea><br><br>

        <button type="submit">Guardar</button>
    </form>
    <br>
    <a href="{{ route('lenguajes.index') }}">Volver a la lista</a>
</body>
</html>