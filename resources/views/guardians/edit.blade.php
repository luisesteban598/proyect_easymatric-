@extends('layouts.app')
@section('title', 'Editar Acudiente')
@section('content')
<div class="page-header"><h1>Editar Acudiente</h1></div>
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header"><i class="fas fa-edit"></i> Datos del Acudiente</div>
            <div class="card-body">
                <form action="{{ route('guardians.update', $guardian) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="row">
                        <div class="col-md-6"><div class="mb-3"><label for="first_name" class="form-label">Primer Nombre <span class="text-danger">*</span></label><input type="text" class="form-control @error('first_name') is-invalid @enderror" id="first_name" name="first_name" value="{{ old('first_name', $guardian->first_name) }}" required>@error('first_name') <div class="invalid-feedback">{{ $message }}</div> @enderror</div></div>
                        <div class="col-md-6"><div class="mb-3"><label for="second_name" class="form-label">Segundo Nombre</label><input type="text" class="form-control @error('second_name') is-invalid @enderror" id="second_name" name="second_name" value="{{ old('second_name', $guardian->second_name) }}">@error('second_name') <div class="invalid-feedback">{{ $message }}</div> @enderror</div></div>
                    </div>
                    <div class="row">
                        <div class="col-md-6"><div class="mb-3"><label for="first_surname" class="form-label">Primer Apellido <span class="text-danger">*</span></label><input type="text" class="form-control @error('first_surname') is-invalid @enderror" id="first_surname" name="first_surname" value="{{ old('first_surname', $guardian->first_surname) }}" required>@error('first_surname') <div class="invalid-feedback">{{ $message }}</div> @enderror</div></div>
                        <div class="col-md-6"><div class="mb-3"><label for="second_surname" class="form-label">Segundo Apellido</label><input type="text" class="form-control @error('second_surname') is-invalid @enderror" id="second_surname" name="second_surname" value="{{ old('second_surname', $guardian->second_surname) }}">@error('second_surname') <div class="invalid-feedback">{{ $message }}</div> @enderror</div></div>
                    </div>
                    <div class="row">
                        <div class="col-md-6"><div class="mb-3"><label for="document" class="form-label">Documento <span class="text-danger">*</span></label><input type="text" class="form-control @error('document') is-invalid @enderror" id="document" name="document" value="{{ old('document', $guardian->document) }}" required>@error('document') <div class="invalid-feedback">{{ $message }}</div> @enderror</div></div>
                        <div class="col-md-6"><div class="mb-3"><label for="phone" class="form-label">Teléfono</label><input type="tel" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $guardian->phone) }}">@error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror</div></div>
                    </div>
                    <div class="mb-3"><label for="email" class="form-label">Email</label><input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $guardian->email) }}">@error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror</div>
                    <div class="d-flex gap-2"><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Actualizar</button><a href="{{ route('guardians.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> Cancelar</a></div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
