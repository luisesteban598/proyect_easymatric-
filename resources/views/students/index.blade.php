@extends('layouts.app')
@section('title', 'Estudiantes')
@section('content')
<div class="page-header">
    <h1>Estudiantes</h1>
    <a href="{{ route('students.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Nuevo Estudiante</a>
</div>
<div class="card">
    <div class="card-header"><i class="fas fa-user-graduate"></i> Listado de Estudiantes</div>
    <div class="card-body">
        @if ($students->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr><th>ID</th><th>Nombre</th><th>Documento</th><th>Acudiente</th><th>Institución</th><th>Acciones</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($students as $student)
                            <tr>
                                <td><span class="badge bg-secondary">{{ $student->id }}</span></td>
                                <td>{{ $student->systemUser->first_name ?? 'N/A' }} {{ $student->systemUser->first_surname ?? '' }}</td>
                                <td>{{ $student->systemUser->document ?? 'N/A' }}</td>
                                <td>{{ $student->guardian->first_name ?? 'N/A' }}</td>
                                <td>{{ $student->institution->name ?? 'N/A' }}</td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('students.show', $student) }}" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a>
                                        <a href="{{ route('students.edit', $student) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                                        <form action="{{ route('students.destroy', $student) }}" method="POST" style="display: inline;">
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
            <nav>{{ $students->links() }}</nav>
        @else
            <div class="empty-state"><i class="fas fa-inbox"></i><p>No hay estudiantes registrados</p></div>
        @endif
    </div>
</div>
@endsection
