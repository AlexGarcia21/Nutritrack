@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card shadow border-0">
                <div class="card-header bg-primary text-white text-center py-3">
                    <!-- Título del formulario de inicio de sesión -->
                    <h5 class="mb-0">Iniciar Sesión en NutriTrack</h5>
                </div>
                <div class="card-body p-4">
                    
                    <!-- Mensaje de error de validación si existe alguno -->
                    @if($errors->any())
                        <div class="alert alert-danger small">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <!-- Formulario que envía datos a la ruta login.post -->
                    <form action="{{ route('login.post') }}" method="POST">
                        <!-- Token de seguridad CSRF -->
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Correo Electrónico:</label>
                            <!-- Input de correo obligatorio y con autofocus -->
                            <input type="email" name="correo" class="form-control" placeholder="ejemplo@correo.com" required autofocus>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Contraseña:</label>
                            <!-- Input de contraseña obligatorio -->
                            <input type="password" name="contrasena" class="form-control" placeholder="********" required>
                        </div>

                        <!-- Botón para enviar el formulario -->
                        <button type="submit" class="btn btn-primary w-100 shadow-sm">
                            Entrar al Sistema
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection