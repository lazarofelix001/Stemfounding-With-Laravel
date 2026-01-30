@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Mis Proyectos</span>
                    <div>
                        <a href="{{ route('entrepreneur.wallet') }}" class="btn btn-success btn-sm me-2">
                            Mi Monedero: €{{ number_format(Auth::user()->wallet, 2) }}
                        </a>
                        <a href="{{ route('entrepreneur.projects.create') }}" class="btn btn-primary btn-sm">
                            Crear Proyecto
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <div class="mb-3">
                        <a href="{{ route('entrepreneur.projects.index', ['status' => 'all']) }}"
                           class="btn btn-sm {{ $status == 'all' ? 'btn-primary' : 'btn-outline-secondary' }}">
                            Todos
                        </a>
                        <a href="{{ route('entrepreneur.projects.index', ['status' => 'pending']) }}"
                           class="btn btn-sm {{ $status == 'pending' ? 'btn-warning' : 'btn-outline-secondary' }}">
                            Pendientes
                        </a>
                        <a href="{{ route('entrepreneur.projects.index', ['status' => 'active']) }}"
                           class="btn btn-sm {{ $status == 'active' ? 'btn-success' : 'btn-outline-secondary' }}">
                            Activos
                        </a>
                        <a href="{{ route('entrepreneur.projects.index', ['status' => 'inactive']) }}"
                           class="btn btn-sm {{ $status == 'inactive' ? 'btn-secondary' : 'btn-outline-secondary' }}">
                            Inactivos
                        </a>
                        <a href="{{ route('entrepreneur.projects.index', ['status' => 'rejected']) }}"
                           class="btn btn-sm {{ $status == 'rejected' ? 'btn-danger' : 'btn-outline-secondary' }}">
                            Rechazados
                        </a>
                    </div>

                    @if($projects->isEmpty())
                        <p class="text-muted">No tienes proyectos todavía.</p>
                    @else
                        <div class="row">
                            @foreach($projects as $project)
                                <div class="col-md-4 mb-3">
                                    <div class="card">
                                        <img src="{{ $project->image_url }}" class="card-img-top" alt="{{ $project->title }}" style="height: 200px; object-fit: cover;">
                                        <div class="card-body">
                                            <h5 class="card-title">{{ $project->title }}</h5>
                                            <p class="card-text">
                                                <small class="text-muted">
                                                    Estado:
                                                    <span class="badge bg-{{ $project->status == 'active' ? 'success' : ($project->status == 'pending' ? 'warning' : 'secondary') }}">
                                                        {{ ucfirst($project->status) }}
                                                    </span>
                                                </small>
                                            </p>
                                            <p class="card-text">
                                                <small>Financiación: €{{ number_format($project->current_funding, 2) }} / €{{ number_format($project->max_funding, 2) }}</small>
                                            </p>
                                            <div class="progress mb-2">
                                                <div class="progress-bar" role="progressbar" style="width: {{ $project->funding_percentage }}%">
                                                    {{ round($project->funding_percentage) }}%
                                                </div>
                                            </div>
                                            <a href="{{ route('entrepreneur.projects.show', $project) }}" class="btn btn-sm btn-primary">Ver Detalle</a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Paginación -->
                        <div class="d-flex justify-content-center">
                            {{ $projects->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
