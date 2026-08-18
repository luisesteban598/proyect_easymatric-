@extends('layouts.app')

@section('title', 'Ver Usuario del Sistema')

@section('content')
<div class="page-header">
    <h1>{{ $systemUser->first_name }} {{ $systemUser->first_surname }}</h1>
    <div class="btn-group">
        <a href="{{ route('system-users.edit', $systemUser) }}" class="btn btn-warning">
            <i class="fas fa-edit"></i> Editar
        </a>
        <form action="{{ route('system-users.destroy', $systemUser) }}" method="POST" style="display: inline;">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger" onclick="return confirm('¿Estás seguro?')">
                <i class="fas fa-trash"></i> Eliminar
            </button>
        </form>
        <a href="{{ route('system-users.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-user-circle"></i> Detalles del Usuario
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p><strong>Documento:</strong></p>
                        <p class="text-muted">{{ $systemUser->document }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Rol:</strong></p>
                        <p><span class="badge bg-info">{{ ucfirst($systemUser->role->name ?? 'N/A') }}</span></p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <p><strong>Email:</strong></p>
                        <p class="text-muted">{{ $systemUser->email }}</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-3">
                        <p><strong>Nombres:</strong></p>
                        <p class="text-muted">{{ $systemUser->first_name }} {{ $systemUser->second_name }}</p>
                    </div>
                    <div class="col-md-3">
                        <p><strong>Apellidos:</strong></p>
                        <p class="text-muted">{{ $systemUser->first_surname }} {{ $systemUser->second_surname }}</p>
                    </div>
                </div>

                <hr>

                <p class="text-muted mb-1">
                    <small><strong>Creado:</strong> {{ $systemUser->created_at->format('d/m/Y H:i:s') }}</small>
                </p>
                <p class="text-muted">
                    <small><strong>Actualizado:</strong> {{ $systemUser->updated_at->format('d/m/Y H:i:s') }}</small>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
