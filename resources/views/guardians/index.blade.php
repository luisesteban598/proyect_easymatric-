@extends('layouts.app')
@section('title', 'Acudientes')
@section('content')
<div class="page-header">
    <h1>Acudientes</h1>
    <a href="{{ route('guardians.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Nuevo Acudiente</a>
</div>
<div class="card">
    <div class="card-header"><i class="fas fa-person-hiking"></i> Listado de Acudientes</div>
    <div class="card-body">
        @if ($guardians->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr><th>ID</th><th>Nombre</th><th>Documento</th><th>Email</th><th>Teléfono</th><th>Acciones</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($guardians as $guardian)
                            <tr>
                                <td><span class="badge bg-secondary">{{ $guardian->id }}</span></td>
                                <td>{{ $guardian->first_name }} {{ $guardian->first_surname }}</td>
                                <td>{{ $guardian->document }}</td>
                                <td>{{ $guardian->email ?? '-' }}</td>
                                <td>{{ $guardian->phone ?? '-' }}</td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('guardians.show', $guardian) }}" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a>
                                        <a href="{{ route('guardians.edit', $guardian) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                                        <form action="{{ route('guardians.destroy', $guardian) }}" method="POST" style="display: inline;">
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
            <nav>{{ $guardians->links() }}</nav>
        @else
            <div class="empty-state"><i class="fas fa-inbox"></i><p>No hay acudientes registrados</p></div>
        @endif
    </div>
</div>
@endsection
