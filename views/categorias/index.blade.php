<!-- resources/views/categorias/index.blade.php -->
<h1>Categorías</h1>
<a href="{{ route('categorias.create') }}">Nueva Categoría</a>
<ul>
@foreach($categorias as $cat)
    <li>
        {{ $cat->nombre }} - {{ $cat->descripcion }}
        <a href="{{ route('categorias.edit', $cat) }}">Editar</a>
        <form action="{{ route('categorias.destroy', $cat) }}" method="POST" style="display:inline">
            @csrf  @method('DELETE')
            <button type="submit">Eliminar</button>
        </form>
    </li>
@endforeach
</ul>