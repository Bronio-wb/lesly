<!DOCTYPE html>
<html>
<head>
    <title>Editar Desafío Usuario</title>
</head>
<body>
    <h1>Editar Desafío Usuario</h1>
    <form action="{{ route('desafiosusuarios.update', $desafiosusuario->id) }}" method="POST">
        @csrf
        @method('PUT')
        <label>ID Usuario:</label>
        <input type="number" name="user_id" value="{{ $desafiosusuario->user_id }}" required><br><br>
        <label>ID Desafío:</label>
        <input type="number" name="challenge_id" value="{{ $desafiosusuario->challenge_id }}" required><br><br>
        <label>Estado:</label>
        <select name="estado" required>
            <option value="pendiente" {{ $desafiosusuario->estado == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
            <option value="completado" {{ $desafiosusuario->estado == 'completado' ? 'selected' : '' }}>Completado</option>
            <option value="fallido" {{ $desafiosusuario->estado == 'fallido' ? 'selected' : '' }}>Fallido</option>
        </select><br><br>
        <label>Fecha Completado (opcional):</label>
        <input type="datetime-local" name="fecha_completado" value="{{ $desafiosusuario->fecha_completado ? \Illuminate\Support\Str::replace(' ', 'T', $desafiosusuario->fecha_completado) : '' }}"><br><br>
        <label>Puntaje (opcional):</label>
        <input type="number" name="puntaje" min="0" max="100" step="0.1" value="{{ $desafiosusuario->puntaje }}"><br><br>
        <button type="submit">Actualizar</button>
    </form>
    <br>
    <a href="{{ route('desafiosusuarios.index') }}">Volver a la lista</a>
</body>
</html>