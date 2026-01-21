<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>STEMFounding</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="/">STEMFounding</a>
            <div class="ms-auto">
                @auth
                    <a href="{{ route('home') }}" class="btn btn-primary">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-primary me-2">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Registrarse</a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8 text-center">
                <h1>Bienvenido a STEMFounding</h1>
                <p class="lead">Plataforma de financiación para proyectos innovadores</p>

                @guest
                    <div class="mt-4">
                        <a href="{{ route('register') }}" class="btn btn-primary btn-lg me-2">Crear Cuenta</a>
                        <a href="{{ route('public.projects') }}" class="btn btn-outline-primary btn-lg">Ver Proyectos</a>
                    </div>
                @endguest
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
