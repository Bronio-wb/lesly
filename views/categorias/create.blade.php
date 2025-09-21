<!-- resources/views/categorias/create.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Agregar Categoría</title>
</head>
<body>
    <h1>Agregar Categoría</h1>
    <form action="{{ route('categorias.store') }}" method="POST">
        @csrf
        <label for="nombre">Nombre:</label>
        <input type="text" name="nombre" id="nombre" required><br><br>

        <label for="descripcion">Descripción:</label>
        <textarea name="descripcion" id="descripcion"></textarea><br><br>

        <button type="submit">Guardar</button>
    </form>
    <br>
    <a href="{{ route('categorias.index') }}">Volver a la lista</a>
</body>
</html>