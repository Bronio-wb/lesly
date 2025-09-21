<!-- resources/views/categorias/edit.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Editar Categoría</title>
</head>
<body>
    <h1>Editar Categoría</h1>
    <form action="{{ route('categorias.update', $categoria->category_id) }}" method="POST">
        @csrf
        @method('PUT')
        <label for="nombre">Nombre:</label>
        <input type="text" name="nombre" id="nombre" value="{{ $categoria->nombre }}" required><br><br>

        <label for="descripcion">Descripción:</label>
        <textarea name="descripcion" id="descripcion">{{ $categoria->descripcion }}</textarea><br><br>

        <button type="submit">Actualizar</button>
    </form>
    <br>
    <a href="{{ route('categorias.index') }}">Volver a la lista</a>
</body>
</html>