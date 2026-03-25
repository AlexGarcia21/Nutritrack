<!-- /*
    * Vista para listar y gestionar los nutriólogos en NutriTrack Pro.
    * Muestra una tarjeta por cada nutriólogo con su foto, nombre, especialidad y opciones para editar o eliminar.
    * Utiliza Bootstrap para el diseño y estilos modernos.
*/ -->

@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-dark">Gestión de Especialistas</h2>
    <a href="{{ route('nutriologos.create') }}" class="btn btn-primary px-4 shadow-sm">
        <i class="bi bi-plus-lg me-1"></i> Añadir Especialista
    </a>
</div>

<div class="row">
    @foreach($nutriologos as $n)
    <div class="col-md-4 mb-4">
        <div class="card h-100 text-center p-3">
            <div class="d-flex justify-content-center mt-3">
                <img src="{{ $n->foto_url ?? 'https://via.placeholder.com/150' }}" 
                     class="rounded-circle shadow-sm" 
                     style="width: 100px; height: 100px; object-fit: cover;">
            </div>
            <div class="card-body">
                <h5 class="card-title fw-bold">{{ $n->user->nombre }}</h5>
                <p class="text-muted mb-1"><i class="bi bi-briefcase me-1"></i> {{ $n->especialidad }}</p>
                <p class="small text-secondary"><i class="bi bi-card-text me-1"></i> Cédula: {{ $n->cedulaProfesional }}</p>
                
                <div class="d-flex justify-content-center gap-2 mt-3">
                    <a href="{{ route('nutriologos.edit', $n->usuario_id) }}" class="btn btn-outline-warning btn-sm px-3">Editar</a>
                    <form action="{{ route('nutriologos.destroy', $n->usuario_id) }}" method="POST">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm px-3" onclick="return confirm('¿Eliminar?')">Eliminar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection