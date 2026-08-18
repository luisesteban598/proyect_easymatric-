@extends('layouts.app')
@section('title', 'Editar Estudiante')
@section('content')
<div class="page-header"><h1>Editar Estudiante</h1></div>
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header"><i class="fas fa-edit"></i> Datos del Estudiante</div>
            <div class="card-body">
                <form action="{{ route('students.update', $student) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label for="system_user_id" class="form-label">Usuario Sistema <span class="text-danger">*</span></label>
                        <select class="form-select @error('system_user_id') is-invalid @enderror" id="system_user_id" name="system_user_id" required>
                            @foreach ($systemUsers as $user) <option value="{{ $user->id }}" {{ old('system_user_id', $student->system_user_id) == $user->id ? 'selected' : '' }}>{{ $user->first_name }} {{ $user->first_surname }}</option> @endforeach
                        </select>
                        @error('system_user_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label for="guardian_id" class="form-label">Acudiente <span class="text-danger">*</span></label>
                        <select class="form-select @error('guardian_id') is-invalid @enderror" id="guardian_id" name="guardian_id" required>
                            @foreach ($guardians as $guardian) <option value="{{ $guardian->id }}" {{ old('guardian_id', $student->guardian_id) == $guardian->id ? 'selected' : '' }}>{{ $guardian->first_name }} {{ $guardian->first_surname }}</option> @endforeach
                        </select>
                        @error('guardian_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label for="institution_id" class="form-label">Institución <span class="text-danger">*</span></label>
                        <select class="form-select @error('institution_id') is-invalid @enderror" id="institution_id" name="institution_id" required>
                            @foreach ($institutions as $inst) <option value="{{ $inst->id }}" {{ old('institution_id', $student->institution_id) == $inst->id ? 'selected' : '' }}>{{ $inst->name }}</option> @endforeach
                        </select>
                        @error('institution_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="d-flex gap-2"><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Actualizar</button><a href="{{ route('students.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> Cancelar</a></div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
