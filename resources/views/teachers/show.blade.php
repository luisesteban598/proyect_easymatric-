@extends('layouts.app')

@section('title', 'Ver Docente')

@section('content')
<div class="page-header">
    <h1>{{ $teacher->systemUser->first_name ?? 'N/A' }} {{ $teacher->systemUser->first_surname ?? '' }}</h1>
    <div class="btn-group">
        <a href="{{ route('teachers.edit', $teacher) }}" class="btn btn-warning">
            <i class="fas fa-edit"></i> Editar
        </a>
        <form action="{{ route('teachers.destroy', $teacher) }}" method="POST" style="display: inline;">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger" onclick="return confirm('¿Estás seguro?')">
                <i class="fas fa-trash"></i> Eliminar
            </button>
        </form>
        <a href="{{ route('teachers.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-user"></i> Información del Docente
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p><strong>Email:</strong></p>
                        <p class="text-muted">{{ $teacher->systemUser->email ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Institución:</strong></p>
                        <p class="text-muted">{{ $teacher->institution->name ?? 'N/A' }}</p>
                    </div>
                </div>
                <hr>
                <p class="text-muted mb-1"><small><strong>Creado:</strong> {{ $teacher->created_at->format('d/m/Y H:i:s') }}</small></p>
                <p class="text-muted"><small><strong>Actualizado:</strong> {{ $teacher->updated_at->format('d/m/Y H:i:s') }}</small></p>
            </div>
        </div>
    </div>
</div>
@endsection
