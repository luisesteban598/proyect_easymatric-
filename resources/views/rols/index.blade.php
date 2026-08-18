@extends('layouts.app')

@section('title', 'Roles')

@section('content')
<div class="page-header">
    <h1>Roles</h1>
    <a href="{{ route('rols.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Nuevo Rol
    </a>
</div>

<div class="card">
    <div class="card-header">
        <i class="fas fa-crown"></i> Listado de Roles
    </div>
    <div class="card-body">
        @if ($rols->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Creado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rols as $rol)
                            <tr>
                                <td><span class="badge bg-secondary">{{ $rol->id }}</span></td>
                                <td>{{ ucfirst($rol->name) }}</td>
                                <td>{{ $rol->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('rols.show', $rol) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i> Ver
                                        </a>
                                        <a href="{{ route('rols.edit', $rol) }}" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i> Editar
                                        </a>
                                        <form action="{{ route('rols.destroy', $rol) }}" method="POST" style="display: inline;">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" 
                                                onclick="return confirm('¿Estás seguro?')">
                                                <i class="fas fa-trash"></i> Eliminar
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <p>No hay roles registrados</p>
                <a href="{{ route('rols.create') }}" class="btn btn-primary btn-sm">Crear el primero</a>
            </div>
        @endif
    </div>
</div>
@endsection
