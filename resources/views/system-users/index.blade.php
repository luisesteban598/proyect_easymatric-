@extends('layouts.app')

@section('title', 'Usuarios del Sistema')

@section('content')
<div class="page-header">
    <h1>Usuarios del Sistema</h1>
    <a href="{{ route('system-users.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Nuevo Usuario
    </a>
</div>

<div class="card">
    <div class="card-header">
        <i class="fas fa-users-cog"></i> Listado de Usuarios
    </div>
    <div class="card-body">
        @if ($systemUsers->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Documento</th>
                            <th>Rol</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($systemUsers as $user)
                            <tr>
                                <td><span class="badge bg-secondary">{{ $user->id }}</span></td>
                                <td>{{ $user->first_name }} {{ $user->first_surname }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->document }}</td>
                                <td><span class="badge bg-info">{{ ucfirst($user->role->name ?? 'N/A') }}</span></td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('system-users.show', $user) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('system-users.edit', $user) }}" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('system-users.destroy', $user) }}" method="POST" style="display: inline;">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <nav>
                {{ $systemUsers->links() }}
            </nav>
        @else
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <p>No hay usuarios registrados</p>
                <a href="{{ route('system-users.create') }}" class="btn btn-primary btn-sm">Crear el primero</a>
            </div>
        @endif
    </div>
</div>
@endsection
