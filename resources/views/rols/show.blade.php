@extends('layouts.app')

@section('title', 'Ver Rol')

@section('content')
<div class="page-header">
    <h1>Rol: {{ ucfirst($rol->name) }}</h1>
    <div class="btn-group">
        <a href="{{ route('rols.edit', $rol) }}" class="btn btn-warning">
            <i class="fas fa-edit"></i> Editar
        </a>
        <form action="{{ route('rols.destroy', $rol) }}" method="POST" style="display: inline;">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger" onclick="return confirm('¿Estás seguro?')">
                <i class="fas fa-trash"></i> Eliminar
            </button>
        </form>
        <a href="{{ route('rols.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-info-circle"></i> Detalles del Rol
            </div>
            <div class="card-body">
                <p class="mb-3">
                    <strong>ID:</strong> <span class="badge bg-secondary">{{ $rol->id }}</span>
                </p>
                <p class="mb-3">
                    <strong>Nombre:</strong> {{ ucfirst($rol->name) }}
                </p>
                <p class="mb-3">
                    <strong>Creado:</strong> {{ $rol->created_at->format('d/m/Y H:i:s') }}
                </p>
                <p class="mb-0">
                    <strong>Actualizado:</strong> {{ $rol->updated_at->format('d/m/Y H:i:s') }}
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
