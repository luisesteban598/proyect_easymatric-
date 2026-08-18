@extends('layouts.app')
@section('title', 'Módulos')
@section('content')
<div class="page-header">
    <h1>Módulos</h1>
    <a href="{{ route('modules.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Nuevo Módulo</a>
</div>
<div class="card">
    <div class="card-header"><i class="fas fa-book"></i> Listado de Módulos</div>
    <div class="card-body">
        @if ($modules->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr><th>ID</th><th>Nombre</th><th>Docente</th><th>Descripción</th><th>Acciones</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($modules as $module)
                            <tr>
                                <td><span class="badge bg-secondary">{{ $module->id }}</span></td>
                                <td>{{ $module->name }}</td>
                                <td>{{ $module->teacher->systemUser->first_name ?? 'N/A' }}</td>
                                <td>{{ substr($module->description ?? '', 0, 30) }}...</td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('modules.show', $module) }}" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a>
                                        <a href="{{ route('modules.edit', $module) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                                        <form action="{{ route('modules.destroy', $module) }}" method="POST" style="display: inline;">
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
            <nav>{{ $modules->links() }}</nav>
        @else
            <div class="empty-state"><i class="fas fa-inbox"></i><p>No hay módulos registrados</p></div>
        @endif
    </div>
</div>
@endsection
