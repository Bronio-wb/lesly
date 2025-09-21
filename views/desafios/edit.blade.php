<!-- resources/views/desafios/edit.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Editar Desafío</title>
</head>
<body>
    <h1>Editar Desafío</h1>
    <form action="{{ route('desafios.update', $desafio->challenge_id) }}" method="POST">
        @csrf
        @method('PUT')
        <label>Curso ID:</label>
        <input type="number" name="course_id" value="{{ $desafio->course_id }}"><br><br>
        <label>Lenguaje ID:</label>
        <input type="number" name="language_id" value="{{ $desafio->language_id }}"><br><br>
        <label>Título:</label>
        <input type="text" name="titulo" value="{{ $desafio->titulo }}" required><br><br>
        <label>Descripción:</label>
        <textarea name="descripcion">{{ $desafio->descripcion }}</textarea><br><br>
        <label>Dificultad:</label>
        <select name="dificultad" required>
            <option value="facil" {{ $desafio->dificultad == 'facil' ? 'selected' : '' }}>Fácil</option>
            <option value="medio" {{ $desafio->dificultad == 'medio' ? 'selected' : '' }}>Medio</option>
            <option value="dificil" {{ $desafio->dificultad == 'dificil' ? 'selected' : '' }}>Difícil</option>
        </select><br><br>
        <label>Solución:</label>
        <textarea name="solucion">{{ $desafio->solucion }}</textarea><br><br>
        <button type="submit">Actualizar</button>
    </form>
    <br>
    <a href="{{ route('desafios.index') }}">Volver a la lista</a>
</body>
</html>