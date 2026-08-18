@extends('layouts.app')

@section('title', 'Instituciones')

@section('content')
<div class="page-header">
    <h1>Instituciones</h1>
    <a href="{{ route('institutions.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Nueva Institución
    </a>
</div>

<div class="card">
    <div class="card-header">
        <i class="fas fa-building"></i> Listado de Instituciones
    </div>
    <div class="card-body">
        @if ($institutions->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Ciudad</th>
                            <th>Email</th>
                            <th>Teléfono</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($institutions as $institution)
                            <tr>
                                <td><span class="badge bg-secondary">{{ $institution->id }}</span></td>
                                <td><strong>{{ $institution->name }}</strong></td>
                                <td>{{ $institution->city ?? '-' }}</td>
                                <td>{{ $institution->email ?? '-' }}</td>
                                <td>{{ $institution->phone ?? '-' }}</td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('institutions.show', $institution) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('institutions.edit', $institution) }}" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('institutions.destroy', $institution) }}" method="POST" style="display: inline;">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <p>No hay instituciones registradas</p>
                <a href="{{ route('institutions.create') }}" class="btn btn-primary btn-sm">Crear la primera</a>
            </div>
        @endif
    </div>
</div>
@endsection
