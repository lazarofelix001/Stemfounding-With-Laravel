@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>{{ $project->title }}</span>
                    <span class="badge bg-{{ $project->status == 'active' ? 'success' : ($project->status == 'pending' ? 'warning' : 'secondary') }}">
                        {{ ucfirst($project->status) }}
                    </span>
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <img src="{{ $project->image_url }}" class="img-fluid rounded" alt="{{ $project->title }}">

                            @if($project->video_url)
                                <div class="mt-3">
                                    <a href="{{ $project->video_url }}" target="_blank" class="btn btn-outline-primary">
                                        Ver Video
                                    </a>
                                </div>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <h5>Descripción</h5>
                            <p>{{ $project->description }}</p>

                            <hr>

                            <h5>Financiación</h5>
                            <p>
                                <strong>Actual:</strong> €{{ number_format($project->current_funding, 2) }}<br>
                                <strong>Mínima:</strong> €{{ number_format($project->min_funding, 2) }}<br>
                                <strong>Máxima:</strong> €{{ number_format($project->max_funding, 2) }}
                            </p>

                            <div class="progress mb-3" style="height: 25px;">
                                <div class="progress-bar" role="progressbar" style="width: {{ $project->funding_percentage }}%">
                                    {{ round($project->funding_percentage) }}%
                                </div>
                            </div>

                            <p>
                                <strong>Fecha Límite:</strong> {{ $project->deadline->format('d/m/Y') }}
                            </p>

                            <a href="{{ route('entrepreneur.projects.index') }}" class="btn btn-secondary">Volver</a>
                        </div>
                    </div>

                    @if($project->status == 'active')
                        <hr>
                        <h5>Inversiones Recibidas</h5>
                        <p class="text-muted">Aquí aparecerán las inversiones (próximo paso)</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
