@extends('layouts.app')
@section('title', 'Ver Curso')
@section('content')
<div class="page-header">
    <h1>{{ $course->name }}</h1>
    <div class="btn-group">
        <a href="{{ route('courses.edit', $course) }}" class="btn btn-warning"><i class="fas fa-edit"></i> Editar</a>
        <form action="{{ route('courses.destroy', $course) }}" method="POST" style="display: inline;">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger" onclick="return confirm('¿Estás seguro?')"><i class="fas fa-trash"></i> Eliminar</button>
        </form>
        <a href="{{ route('courses.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Volver</a>
    </div>
</div>
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header"><i class="fas fa-info-circle"></i> Detalles</div>
            <div class="card-body">
                <p><strong>Módulo:</strong> {{ $course->module->name ?? 'N/A' }}</p>
                <p><strong>Docente:</strong> {{ $course->teacher->systemUser->first_name ?? 'N/A' }}</p>
                <p><strong>Duración:</strong> {{ $course->duration ?? 'N/A' }} horas</p>
                <p><strong>Descripción:</strong></p>
                <p class="text-muted">{{ $course->description ?? 'No especificada' }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
