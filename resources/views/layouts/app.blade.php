/*
    * Vista base para la aplicación NutriTrack Pro.
    * Incluye Bootstrap para estilos y SweetAlert2 para notificaciones.
    * Define una barra de navegación común y un contenedor principal para el contenido específico de cada página. 
*/

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NutriTrack Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; }
        .navbar { background: #2c3e50; }
        .card { border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="#"><i class="bi bi-heart-pulse-fill me-2"></i>NutriTrack</a>
            <div class="navbar-nav">
                <a class="nav-link" href="{{ route('nutriologos.index') }}">Nutriólogos</a>
                <a class="nav-link" href="#">Pacientes</a>
                <a class="nav-link" href="#">Dietas</a>
            </div>
        </div>
    </nav>

    <main class="container">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@if(session('success'))
    <script>
        Swal.fire('¡Hecho!', '{{ session("success") }}', 'success');
    </script>
@endif
</body>
</html>