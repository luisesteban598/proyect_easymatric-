@extends('layouts.app')
@section('title', 'Cursos')
@section('content')
<div class="page-header">
    <h1>Cursos</h1>
    <a href="{{ route('courses.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Nuevo Curso</a>
</div>
<div class="card">
    <div class="card-header"><i class="fas fa-book-open"></i> Listado de Cursos</div>
    <div class="card-body">
        @if ($courses->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr><th>ID</th><th>Nombre</th><th>Módulo</th><th>Docente</th><th>Duración</th><th>Acciones</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($courses as $course)
                            <tr>
                                <td><span class="badge bg-secondary">{{ $course->id }}</span></td>
                                <td>{{ $course->name }}</td>
                                <td>{{ $course->module->name ?? 'N/A' }}</td>
                                <td>{{ $course->teacher->systemUser->first_name ?? 'N/A' }}</td>
                                <td>{{ $course->duration ?? 'N/A' }} horas</td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('courses.show', $course) }}" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a>
                                        <a href="{{ route('courses.edit', $course) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                                        <form action="{{ route('courses.destroy', $course) }}" method="POST" style="display: inline;">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro?')"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <nav>{{ $courses->links() }}</nav>
        @else
            <div class="empty-state"><i class="fas fa-inbox"></i><p>No hay cursos registrados</p></div>
        @endif
    </div>
</div>
@endsection
