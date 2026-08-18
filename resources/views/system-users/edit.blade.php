@extends('layouts.app')

@section('title', 'Editar Usuario del Sistema')

@section('content')
<div class="page-header">
    <h1>Editar Usuario del Sistema</h1>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-edit"></i> Datos del Usuario
            </div>
            <div class="card-body">
                <form action="{{ route('system-users.update', $systemUser) }}" method="POST">
                    @csrf @method('PUT')

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="first_name" class="form-label">Primer Nombre <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('first_name') is-invalid @enderror" 
                                    id="first_name" name="first_name" value="{{ old('first_name', $systemUser->first_name) }}" required>
                                @error('first_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="second_name" class="form-label">Segundo Nombre</label>
                                <input type="text" class="form-control @error('second_name') is-invalid @enderror" 
                                    id="second_name" name="second_name" value="{{ old('second_name', $systemUser->second_name) }}">
                                @error('second_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="first_surname" class="form-label">Primer Apellido <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('first_surname') is-invalid @enderror" 
                                    id="first_surname" name="first_surname" value="{{ old('first_surname', $systemUser->first_surname) }}" required>
                                @error('first_surname')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="second_surname" class="form-label">Segundo Apellido</label>
                                <input type="text" class="form-control @error('second_surname') is-invalid @enderror" 
                                    id="second_surname" name="second_surname" value="{{ old('second_surname', $systemUser->second_surname) }}">
                                @error('second_surname')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="document" class="form-label">Documento <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('document') is-invalid @enderror" 
                                    id="document" name="document" value="{{ old('document', $systemUser->document) }}" required>
                                @error('document')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="rol_id" class="form-label">Rol <span class="text-danger">*</span></label>
                                <select class="form-select @error('rol_id') is-invalid @enderror" 
                                    id="rol_id" name="rol_id" required>
                                    <option value="">Seleccionar rol</option>
                                    @foreach ($roles as $rol)
                                        <option value="{{ $rol->id }}" {{ old('rol_id', $systemUser->rol_id) == $rol->id ? 'selected' : '' }}>
                                            {{ ucfirst($rol->name) }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('rol_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                    id="email" name="email" value="{{ old('email', $systemUser->email) }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="password" class="form-label">Contraseña (dejar en blanco para no cambiar)</label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                    id="password" name="password">
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Mínimo 8 caracteres si se especifica</small>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Actualizar
                        </button>
                        <a href="{{ route('system-users.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
