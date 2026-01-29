@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Proyectos Disponibles para Invertir</span>
                    <div>
                        <a href="{{ route('investor.wallet') }}" class="btn btn-success btn-sm">
                            Mi Monedero: €{{ number_format(Auth::user()->wallet, 2) }}
                        </a>
                        <a href="{{ route('investor.investments.index') }}" class="btn btn-primary btn-sm">
                            Mis Inversiones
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

                    @if($projects->isEmpty())
                        <p class="text-muted">No hay proyectos activos en este momento.</p>
                    @else
                        <div class="row">
                            @foreach($projects as $project)
                                <div class="col-md-4 mb-4">
                                    <div class="card h-100">
                                        <img src="{{ $project->image_url }}" class="card-img-top" alt="{{ $project->title }}" style="height: 200px; object-fit: cover;">
                                        <div class="card-body d-flex flex-column">
                                            <h5 class="card-title">{{ $project->title }}</h5>
                                            <p class="card-text text-muted small">
                                                Por: {{ $project->user->name }}
                                            </p>
                                            <p class="card-text">{{ Str::limit($project->description, 100) }}</p>

                                            <div class="mt-auto">
                                                <p class="mb-1">
                                                    <strong>Financiación:</strong><br>
                                                    €{{ number_format($project->current_funding, 2) }} / €{{ number_format($project->max_funding, 2) }}
                                                </p>

                                                <div class="progress mb-3" style="height: 20px;">
                                                    <div class="progress-bar bg-success" role="progressbar" style="width: {{ $project->funding_percentage }}%">
                                                        {{ round($project->funding_percentage) }}%
                                                    </div>
                                                </div>

                                                <p class="small text-muted mb-2">
                                                    Fecha límite: {{ $project->deadline->format('d/m/Y') }}
                                                </p>

                                                <a href="{{ route('investor.projects.show', $project) }}" class="btn btn-primary w-100">
                                                    Ver Detalles e Invertir
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="d-flex justify-content-center mt-3">
                            {{ $projects->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
