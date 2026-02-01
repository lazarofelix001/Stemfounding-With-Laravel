<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todos los Proyectos - STEMFounding</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/animations.css') }}">
    <style>
        .project-card {
            transition: transform 0.3s, box-shadow 0.3s;
            height: 100%;
        }
        .project-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="{{ route('home.public') }}">🚀 STEMFounding</a>
            <div class="ms-auto">
                @auth
                    <a href="{{ route('home') }}" class="btn btn-outline-primary me-2">Mi Panel</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-primary me-2">Iniciar Sesión</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Registrarse</a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <h1 class="mb-4">Todos los Proyectos Activos</h1>

        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('public.projects') }}">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Buscar proyectos..." value="{{ request('search') }}">
                        <button class="btn btn-primary" type="submit">Buscar</button>
                        @if(request('search'))
                            <a href="{{ route('public.projects') }}" class="btn btn-secondary">Limpiar</a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        @if($projects->isEmpty())
            <div class="text-center py-5">
                <h4 class="text-muted">No se encontraron proyectos</h4>
            </div>
        @else
            <div class="row g-4">
                @foreach($projects as $project)
                    <div class="col-md-4">
                        <div class="card project-card">
                            <img src="{{ $project->image_url }}" class="card-img-top" alt="{{ $project->title }}" style="height: 200px; object-fit: cover;">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">{{ $project->title }}</h5>
                                <p class="text-muted small mb-2">Por {{ $project->user->name }}</p>
                                <p class="card-text flex-grow-1">{{ Str::limit($project->description, 100) }}</p>

                                <div class="progress mb-2" style="height: 20px;">
                                    <div class="progress-bar bg-success" style="width: {{ $project->funding_percentage }}%">
                                        {{ round($project->funding_percentage) }}%
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between mb-2">
                                    <small><strong>€{{ number_format($project->current_funding, 2) }}</strong></small>
                                    <small class="text-muted">de €{{ number_format($project->max_funding, 2) }}</small>
                                </div>

                                <small class="text-muted mb-3">
                                    Fecha límite: {{ $project->deadline->format('d/m/Y') }}
                                </small>

                                <a href="{{ route('public.project.detail', $project) }}" class="btn btn-primary w-100">
                                    Ver Detalles
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $projects->links() }}
            </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
