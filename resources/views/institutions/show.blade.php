@extends('layouts.app')

@section('title', 'Ver Institución')

@section('content')
<div class="page-header">
    <h1>{{ $institution->name }}</h1>
    <div class="btn-group">
        <a href="{{ route('institutions.edit', $institution) }}" class="btn btn-warning">
            <i class="fas fa-edit"></i> Editar
        </a>
        <form action="{{ route('institutions.destroy', $institution) }}" method="POST" style="display: inline;">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger" onclick="return confirm('¿Estás seguro?')">
                <i class="fas fa-trash"></i> Eliminar
            </button>
        </form>
        <a href="{{ route('institutions.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-building"></i> Detalles de la Institución
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p><strong>Nombre:</strong></p>
                        <p class="text-muted">{{ $institution->name }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Ciudad:</strong></p>
                        <p class="text-muted">{{ $institution->city }}</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <p><strong>Email:</strong></p>
                        <p class="text-muted">{{ $institution->email ?? 'No especificado' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Teléfono:</strong></p>
                        <p class="text-muted">{{ $institution->phone ?? 'No especificado' }}</p>
                    </div>
                </div>

                <div class="mb-3">
                    <p><strong>Dirección:</strong></p>
                    <p class="text-muted">{{ $institution->address ?? 'No especificada' }}</p>
                </div>

                <hr>

                <p class="text-muted mb-1">
                    <small><strong>Creado:</strong> {{ $institution->created_at->format('d/m/Y H:i:s') }}</small>
                </p>
                <p class="text-muted">
                    <small><strong>Actualizado:</strong> {{ $institution->updated_at->format('d/m/Y H:i:s') }}</small>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
