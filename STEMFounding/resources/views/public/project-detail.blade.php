<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $project->title }} - STEMFounding</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/animations.css') }}">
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
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <img src="{{ $project->image_url }}" class="card-img-top" alt="{{ $project->title }}">
                    <div class="card-body">
                        <h1 class="mb-3">{{ $project->title }}</h1>

                        <div class="d-flex align-items-center mb-3">
                            <div class="me-3">
                                <small class="text-muted">Emprendedor:</small><br>
                                <strong>{{ $project->user->name }}</strong>
                            </div>
                        </div>

                        <h5>Descripción del Proyecto</h5>
                        <p class="lead">{{ $project->description }}</p>

                        @if($project->video_url)
                            <hr>
                            <h5>Video del Proyecto</h5>
                            <a href="{{ $project->video_url }}" target="_blank" class="btn btn-outline-primary">
                                Ver Video
                            </a>
                        @endif

                        <hr>

                        <h5>Inversores Participantes</h5>
                        <p class="text-muted">{{ $project->investments->count() }} personas han invertido en este proyecto</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card sticky-top" style="top: 20px;">
                    <div class="card-body">
                        <h4 class="mb-3">Financiación</h4>

                        <div class="mb-3">
                            <h2 class="text-success mb-0">€{{ number_format($project->current_funding, 2) }}</h2>
                            <small class="text-muted">de €{{ number_format($project->max_funding, 2) }}</small>
                        </div>

                        <div class="progress mb-3" style="height: 30px;">
                            <div class="progress-bar bg-success" style="width: {{ $project->funding_percentage }}%">
                                {{ round($project->funding_percentage) }}%
                            </div>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted">Objetivo Mínimo:</small><br>
                            <strong>€{{ number_format($project->min_funding, 2) }}</strong>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted">Objetivo Máximo:</small><br>
                            <strong>€{{ number_format($project->max_funding, 2) }}</strong>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted">Fecha Límite:</small><br>
                            <strong>{{ $project->deadline->format('d/m/Y') }}</strong>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted">Inversores:</small><br>
                            <strong>{{ $project->investments->count() }}</strong>
                        </div>

                        <hr>

                        @guest
                            <div class="alert alert-info">
                                <strong>¿Quieres invertir?</strong><br>
                                <a href="{{ route('register') }}">Regístrate como inversor</a> para apoyar este proyecto.
                            </div>
                        @else
                            @if(Auth::user()->role === 'investor')
                                <a href="{{ route('investor.projects.show', $project) }}" class="btn btn-success btn-lg w-100">
                                    Invertir Ahora
                                </a>
                            @else
                                <div class="alert alert-warning">
                                    Solo los inversores pueden financiar proyectos.
                                </div>
                            @endif
                        @endguest
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-4">
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Historial de Actualizaciones</h5>
                    </div>
                    <div class="card-body">
                        @if($project->updates->isEmpty())
                            <p class="text-muted">No hay actualizaciones registradas.</p>
                        @else
                            @foreach($project->updates()->orderBy('created_at', 'desc')->get() as $update)
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <strong>
                                                    @if($update->type === 'created')
                                                        🎉 Proyecto Creado
                                                    @elseif($update->type === 'edited')
                                                        ✏️ Proyecto Actualizado
                                                    @elseif($update->type === 'finalized')
                                                        ✅ Proyecto Finalizado con Éxito
                                                    @endif
                                                </strong>
                                                <p class="text-muted mb-0 small">{{ $update->created_at->format('d/m/Y H:i') }}</p>
                                            </div>
                                        </div>

                                        <p class="mb-0 mt-2">{{ $update->description }}</p>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>
        </div>
            <a href="{{ route('public.projects') }}" class="btn btn-outline-primary">← Ver Más Proyectos</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
