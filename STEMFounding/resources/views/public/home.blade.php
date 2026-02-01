<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>STEMFounding - Financiación para Proyectos Innovadores</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/animations.css') }}">
    <style>
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 60px 0;
        }
        .carousel-item img {
            height: 500px;
            object-fit: cover;
            filter: brightness(0.7);
        }
        .carousel-caption {
            background: rgba(0, 0, 0, 0.6);
            padding: 20px;
            border-radius: 10px;
        }
        .project-card {
            transition: transform 0.3s, box-shadow 0.3s;
            height: 100%;
        }
        .project-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        .progress {
            height: 25px;
        }
        .navbar {
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .cta-section {
            background: #f8f9fa;
            padding: 60px 0;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="{{ route('home.public') }}">
                🚀 STEMFounding
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('public.projects') }}">Explorar Proyectos</a>
                    </li>
                    @auth
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('home') }}">Mi Panel</a>
                        </li>
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-link nav-link">Cerrar Sesión</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Iniciar Sesión</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-primary ms-2" href="{{ route('register') }}">Registrarse</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <section class="hero-section text-center">
        <div class="container">
            <h1 class="display-4 fw-bold mb-3">Financia el Futuro de la Innovación</h1>
            <p class="lead mb-4">Descubre proyectos innovadores y ayuda a emprendedores a hacer realidad sus ideas</p>
            <div class="d-flex gap-3 justify-content-center">
                <a href="{{ route('public.projects') }}" class="btn btn-light btn-lg">Explorar Proyectos</a>
                @guest
                    <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg">Únete Ahora</a>
                @endguest
            </div>
        </div>
    </section>

    @if($featuredProjects->isNotEmpty())
    <section class="container my-5">
        <h2 class="text-center mb-4">Proyectos Destacados</h2>

        <div id="projectCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                @foreach($featuredProjects as $index => $project)
                    <button type="button" data-bs-target="#projectCarousel" data-bs-slide-to="{{ $index }}"
                            class="{{ $index === 0 ? 'active' : '' }}"></button>
                @endforeach
            </div>

            <div class="carousel-inner rounded">
                @foreach($featuredProjects as $index => $project)
                    <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                        <img src="{{ $project->image_url }}" class="d-block w-100" alt="{{ $project->title }}">
                        <div class="carousel-caption">
                            <h3>{{ $project->title }}</h3>
                            <p>{{ Str::limit($project->description, 120) }}</p>
                            <div class="progress mb-3">
                                <div class="progress-bar bg-success" style="width: {{ $project->funding_percentage }}%">
                                    {{ round($project->funding_percentage) }}%
                                </div>
                            </div>
                            <p class="mb-2">
                                <strong>€{{ number_format($project->current_funding, 2) }}</strong> de €{{ number_format($project->max_funding, 2) }}
                            </p>
                            <a href="{{ route('public.project.detail', $project) }}" class="btn btn-primary">Ver Proyecto</a>
                        </div>
                    </div>
                @endforeach
            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#projectCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#projectCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
    </section>
    @endif

    <section class="container my-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Proyectos Activos</h2>
            <a href="{{ route('public.projects') }}" class="btn btn-outline-primary">Ver Todos</a>
        </div>

        @if($activeProjects->isEmpty())
            <div class="text-center py-5">
                <h4 class="text-muted">No hay proyectos activos en este momento</h4>
                @guest
                    <p>¿Tienes un proyecto? <a href="{{ route('register') }}">Regístrate como emprendedor</a></p>
                @endguest
            </div>
        @else
            <div class="row g-4">
                @foreach($activeProjects as $index => $project)
                    <div class="col-md-4">
                        <div class="card project-card project-card-animated animate-fadeInUp animate-delay-{{ min($index + 1, 6) }}">
                            <img src="{{ $project->image_url }}" class="card-img-top" alt="{{ $project->title }}" style="height: 200px; object-fit: cover;">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">{{ $project->title }}</h5>
                                <p class="text-muted small mb-2">Por {{ $project->user->name }}</p>
                                <p class="card-text flex-grow-1">{{ Str::limit($project->description, 80) }}</p>

                                <div class="progress progress-animated mb-2">
                                    <div class="progress-bar bg-success" style="--progress-width: {{ $project->funding_percentage }}%">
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
                {{ $activeProjects->links() }}
            </div>
        @endif
    </section>

    @guest
    <section class="cta-section">
        <div class="container text-center">
            <h2 class="mb-4">¿Listo para Comenzar?</h2>
            <p class="lead mb-4">Únete a nuestra comunidad de inversores y emprendedores</p>
            <div class="d-flex gap-3 justify-content-center">
                <div class="card" style="width: 18rem;">
                    <div class="card-body">
                        <h5 class="card-title">Soy Inversor</h5>
                        <p class="card-text">Descubre y financia proyectos innovadores</p>
                        <a href="{{ route('register') }}" class="btn btn-primary">Registrarme</a>
                    </div>
                </div>
                <div class="card" style="width: 18rem;">
                    <div class="card-body">
                        <h5 class="card-title">Soy Emprendedor</h5>
                        <p class="card-text">Presenta tu proyecto y consigue financiación</p>
                        <a href="{{ route('register') }}" class="btn btn-success">Registrarme</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endguest

    <footer class="bg-dark text-white text-center py-4 mt-5">
        <div class="container">
            <p class="mb-0">&copy; 2026 STEMFounding. Plataforma de microfinanciación para proyectos innovadores.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

