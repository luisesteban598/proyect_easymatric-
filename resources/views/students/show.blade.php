@extends('layouts.app')
@section('title', 'Ver Estudiante')
@section('content')
<div class="page-header">
    <h1>{{ $student->systemUser->first_name ?? 'N/A' }} {{ $student->systemUser->first_surname ?? '' }}</h1>
    <div class="btn-group">
        <a href="{{ route('students.edit', $student) }}" class="btn btn-warning"><i class="fas fa-edit"></i> Editar</a>
        <form action="{{ route('students.destroy', $student) }}" method="POST" style="display: inline;">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger" onclick="return confirm('¿Estás seguro?')"><i class="fas fa-trash"></i> Eliminar</button>
        </form>
        <a href="{{ route('students.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Volver</a>
    </div>
</div>
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header"><i class="fas fa-info-circle"></i> Detalles</div>
            <div class="card-body">
                <p><strong>Documento:</strong> {{ $student->systemUser->document ?? 'N/A' }}</p>
                <p><strong>Acudiente:</strong> {{ $student->guardian->first_name ?? 'N/A' }} {{ $student->guardian->first_surname ?? '' }}</p>
                <p><strong>Institución:</strong> {{ $student->institution->name ?? 'N/A' }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
