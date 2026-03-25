{{-- Declaración del tipo de documento HTML5 --}}
<!DOCTYPE html>

{{-- Elemento raíz HTML con idioma español --}}
<html lang="es">

{{-- Sección de encabezado del documento --}}
<head>
    {{-- Metadatos para codificación de caracteres --}}
    <meta charset="UTF-8">
    {{-- Configuración de viewport para dispositivos móviles --}}
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- Título de la página --}}
    <title>NutriTrack Pro</title>
    {{-- Enlace a Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Enlace a iconos de Bootstrap --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    {{-- Estilos personalizados --}}
    <style>
        body { background-color: #f8f9fa; }
        .navbar { background: #2c3e50; }
        .card { border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
    </style>
</head>

{{-- Cuerpo del documento --}}
<body>
    {{-- Barra de navegación --}}
    <nav class="navbar navbar-expand-lg navbar-dark mb-4 shadow-sm">
        <div class="container">
            {{-- Marca de la aplicación --}}
            <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
                <i class="bi bi-heart-pulse-fill me-2"></i>NutriTrack
            </a>

            {{-- Botón para colapsar la navegación en móviles --}}
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                {{-- Enlaces de navegación de la izquierda --}}
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('nutriologos.index') }}">Nutriólogos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Pacientes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Dietas</a>
                    </li>
                </ul>

                {{-- Menú de la derecha (Usuario / Login) --}}
                <ul class="navbar-nav ms-auto">
                    {{-- Si el usuario está autenticado --}}
                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle active" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle me-1"></i> {{ auth()->user()->nombre }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow">
                                <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i>Mi Perfil</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    {{-- Formulario para cerrar sesión --}}
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bi bi-box-arrow-right me-2"></i> Cerrar Sesión
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endauth

                    {{-- Si el usuario es invitado --}}
                    @guest
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Iniciar Sesión</a>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    {{-- Contenido principal de la página --}}
    <main class="container">
        @yield('content')
    </main>

    {{-- Scripts necesarios --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- Notificaciones de éxito --}}
    @if(session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: '¡Hecho!',
                text: '{{ session("success") }}',
                timer: 3000,
                showConfirmButton: false
            });
        </script>
    @endif
</body>
</html>