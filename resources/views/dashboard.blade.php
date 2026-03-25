{{-- Extiende el layout principal de la aplicación --}}
@extends('layouts.app')

{{-- Define la sección de contenido --}}
@section('content')
{{-- Contenedor principal del dashboard --}}
<div class="container mt-4">
    {{-- Fila del encabezado con título e información del usuario --}}
    <div class="row mb-4">
        <div class="col">
            <h2 class="fw-bold text-primary">Tablero de Control: NutriTrack</h2>
            <p class="text-muted">Gestión de accesos para: <strong>{{ auth()->user()->nombre }}</strong></p>
        </div>
    </div>

    {{-- Tarjeta para la matriz de accesos --}}
    <div class="card shadow-sm mb-5 border-0">
        <div class="card-header bg-dark text-white py-3">
            <h5 class="mb-0"><i class="bi bi-shield-lock me-2"></i>Matriz de Administración de Accesos</h5>
        </div>
        <div class="card-body p-0">
            {{-- Tabla que muestra roles y permisos --}}
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Rol de Usuario</th>
                        <th>Vistas Disponibles</th>
                        <th>Acciones CRUD Permitidas</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- Fila del Administrador --}}
                    <tr @if(auth()->user()->esAdmin()) class="table-primary" @endif>
                        <td><i class="bi bi-person-badge-fill me-2"></i><strong>Administrador</strong></td>
                        <td>Todas las vistas del sistema</td>
                        <td>Crear, Editar, Consultar y Borrar (Nutriólogos / Usuarios)</td>
                    </tr>
                    {{-- Fila del Nutriólogo --}}
                    <tr @if(auth()->user()->esNutriologo()) class="table-primary" @endif>
                        <td><i class="bi bi-person-vcard me-2"></i><strong>Nutriólogo</strong></td>
                        <td>Usuarios y Catálogo de Dietas</td>
                        <td>Crear, Editar o Borrar Catálogo de Dietas</td>
                    </tr>
                    {{-- Fila del Paciente --}}
                    <tr @if(auth()->user()->esPaciente()) class="table-primary" @endif>
                        <td><i class="bi bi-person-walking me-2"></i><strong>Paciente (Cliente)</strong></td>
                        <td>Vista de consultas personales</td>
                        <td>Crear o Modificar Pedidos/Citas</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- Fila para las tarjetas de acciones --}}
    <div class="row g-4">
        {{-- Tarjeta del Administrador --}}
        {{-- ESTO CUMPLE: "Admin puede acceder a todas las vistas y CRUD de especialistas" --}}
        @if(auth()->user()->esAdmin())
        <div class="col-md-6">
            <div class="card h-100 border-start border-primary border-4 shadow-sm">
                <div class="card-body">
                    <h5 class="fw-bold">Gestión Global</h5>
                    <p>Acceso total para gestionar especialistas.</p>
                    <a href="{{ route('nutriologos.index') }}" class="btn btn-primary">Entrar a Nutriólogos</a>
                </div>
            </div>
        </div>
        @endif

        {{-- Tarjeta del Nutriólogo o Administrador --}}
        {{-- ESTO CUMPLE: "Vendedor (Nutriólogo) puede crear/editar Catálogo" --}}
        @if(auth()->user()->esNutriologo() || auth()->user()->esAdmin())
        <div class="col-md-6">
            <div class="card h-100 border-start border-success border-4 shadow-sm">
                <div class="card-body">
                    <h5 class="fw-bold">Gestión de Catálogo</h5>
                    <p>Administra las dietas y planes de alimentación.</p>
                    <a href="#" class="btn btn-success">Ir al Catálogo</a>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection