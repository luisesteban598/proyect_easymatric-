@extends('layouts.app')
@section('title', 'Ver Acudiente')
@section('content')
<div class="page-header">
    <h1>{{ $guardian->first_name }} {{ $guardian->first_surname }}</h1>
    <div class="btn-group">
        <a href="{{ route('guardians.edit', $guardian) }}" class="btn btn-warning"><i class="fas fa-edit"></i> Editar</a>
        <form action="{{ route('guardians.destroy', $guardian) }}" method="POST" style="display: inline;">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger" onclick="return confirm('¿Estás seguro?')"><i class="fas fa-trash"></i> Eliminar</button>
        </form>
        <a href="{{ route('guardians.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Volver</a>
    </div>
</div>
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header"><i class="fas fa-info-circle"></i> Detalles</div>
            <div class="card-body">
                <p><strong>Documento:</strong> {{ $guardian->document }}</p>
                <p><strong>Email:</strong> {{ $guardian->email ?? 'No especificado' }}</p>
                <p><strong>Teléfono:</strong> {{ $guardian->phone ?? 'No especificado' }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
