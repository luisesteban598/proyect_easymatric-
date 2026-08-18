@extends('layouts.app')
@section('title', 'Ver Módulo')
@section('content')
<div class="page-header">
    <h1>{{ $module->name }}</h1>
    <div class="btn-group">
        <a href="{{ route('modules.edit', $module) }}" class="btn btn-warning"><i class="fas fa-edit"></i> Editar</a>
        <form action="{{ route('modules.destroy', $module) }}" method="POST" style="display: inline;">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger" onclick="return confirm('¿Estás seguro?')"><i class="fas fa-trash"></i> Eliminar</button>
        </form>
        <a href="{{ route('modules.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Volver</a>
    </div>
</div>
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header"><i class="fas fa-info-circle"></i> Detalles</div>
            <div class="card-body">
                <p><strong>Docente:</strong> {{ $module->teacher->systemUser->first_name ?? 'N/A' }} {{ $module->teacher->systemUser->first_surname ?? '' }}</p>
                <p><strong>Descripción:</strong></p>
                <p class="text-muted">{{ $module->description ?? 'No especificada' }}</p>
                <hr>
                <p class="text-muted mb-0"><small><strong>Creado:</strong> {{ $module->created_at->format('d/m/Y H:i:s') }}</small></p>
            </div>
        </div>
    </div>
</div>
@endsection
