@extends('layouts.app')

@section('title', 'Docentes')

@section('content')
<div class="page-header">
    <h1>Docentes</h1>
    <a href="{{ route('teachers.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Nuevo Docente
    </a>
</div>

<div class="card">
    <div class="card-header">
        <i class="fas fa-chalkboard-user"></i> Listado de Docentes
    </div>
    <div class="card-body">
        @if ($teachers->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Institución</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($teachers as $teacher)
                            <tr>
                                <td><span class="badge bg-secondary">{{ $teacher->id }}</span></td>
                                <td>{{ $teacher->systemUser->first_name ?? 'N/A' }} {{ $teacher->systemUser->first_surname ?? '' }}</td>
                                <td>{{ $teacher->systemUser->email ?? 'N/A' }}</td>
                                <td>{{ $teacher->institution->name ?? 'N/A' }}</td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('teachers.show', $teacher) }}" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a>
                                        <a href="{{ route('teachers.edit', $teacher) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                                        <form action="{{ route('teachers.destroy', $teacher) }}" method="POST" style="display: inline;">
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
            <nav>{{ $teachers->links() }}</nav>
        @else
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <p>No hay docentes registrados</p>
                <a href="{{ route('teachers.create') }}" class="btn btn-primary btn-sm">Crear el primero</a>
            </div>
        @endif
    </div>
</div>
@endsection
