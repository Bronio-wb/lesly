<!-- @extends('admin.dashboard')

@section('dashboard-section')
    <div class="section-title">Gestión de Usuarios</div>
    <div class="table-container">
        <table class="dashboard-table">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Rol</th>
                    <th>Estado</th>
                    <th>Racha Activa</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
            @foreach($usuarios as $usuario)
                <tr>
                    <td>{{ $usuario->nombre }}</td>
                    <td>{{ $usuario->email }}</td>
                    <td>
                        @if($usuario->rol === 'admin')
                            <span style="color:#bbb">Administrador</span>
                        @elseif($usuario->rol === 'desarrollador')
                            Desarrollador
                        @else
                            Usuario
                        @endif
                    </td>
                    <td>
                        <span class="{{ $usuario->estado ? 'estado-activo' : 'estado-inactivo' }}">
                            {{ $usuario->estado ? 'Activo' : 'Inactivo' }}
                        </span>
                    </td>
                    <td>{{ $usuario->racha_activa }} días</td>
                    <td>
                        <button class="accion-btn btn-reset">Restablecer contraseña</button>
                        <button class="accion-btn btn-delete">Eliminar</button>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection -->
<!DOCTYPE html>
<html>
<head>
    <title>Usuarios</title>
</head>
<body>
    <h1>Lista de Usuarios</h1>
    <ul>
    @foreach ($usuarios as $usuario)
        <li>{{ $usuario->nombre }} ({{ $usuario->rol }})</li>
    @endforeach
    </ul>
</body>
</html>