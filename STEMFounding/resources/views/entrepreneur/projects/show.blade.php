@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>{{ $project->title }}</span>
                    <div>
                        <span class="badge bg-{{ $project->status == 'active' ? 'success' : ($project->status == 'pending' ? 'warning' : ($project->status == 'rejected' ? 'danger' : 'secondary')) }}">
                            {{ ucfirst($project->status) }}
                        </span>
                        <a href="{{ route('entrepreneur.projects.index') }}" class="btn btn-secondary btn-sm ms-2">Volver</a>
                    </div>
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
                                <strong>Recaudado:</strong> €{{ number_format($project->current_funding, 2) }}<br>
                                <strong>Mínima:</strong> €{{ number_format($project->min_funding, 2) }}<br>
                                <strong>Máxima:</strong> €{{ number_format($project->max_funding, 2) }}
                            </p>

                            <div class="progress mb-3" style="height: 25px;">
                                <div class="progress-bar
                                    @if($project->current_funding >= $project->min_funding) bg-success
                                    @else bg-warning
                                    @endif"
                                    role="progressbar"
                                    style="width: {{ $project->funding_percentage }}%">
                                    {{ round($project->funding_percentage) }}%
                                </div>
                            </div>

                            @if($project->current_funding >= $project->min_funding)
                                <div class="alert alert-success">
                                    ✓ Has alcanzado el objetivo mínimo
                                </div>

                                @if($project->status === 'active')
                                    <form action="{{ route('entrepreneur.projects.finalize', $project) }}" method="POST"
                                          onsubmit="return confirm('¿Finalizar el proyecto y transferir €{{ number_format($project->current_funding, 2) }} a tu monedero?')">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-lg w-100">
                                            Finalizar Proyecto y Recibir Fondos (€{{ number_format($project->current_funding, 2) }})
                                        </button>
                                    </form>
                                @endif

                                @if($project->status === 'inactive')
                                    <div class="alert alert-info">
                                        <strong>Proyecto Finalizado</strong><br>
                                        Los fondos ya fueron transferidos a tu monedero.
                                    </div>
                                @endif
                            @else
                                <div class="alert alert-warning">
                                    Necesitas €{{ number_format($project->min_funding - $project->current_funding, 2) }} más para alcanzar el mínimo
                                </div>
                            @endif
                            {{-- FIN BLOQUE --}}

                            <p>
                                <strong>Fecha Límite:</strong> {{ $project->deadline->format('d/m/Y') }}
                                @if($project->deadline < now())
                                    <span class="badge bg-danger">Expirado</span>
                                @endif
                            </p>

                            @if($project->status == 'pending')
                                <div class="alert alert-info">
                                    Tu proyecto está pendiente de aprobación por un administrador.
                                </div>
                            @endif

                            @if($project->status == 'rejected')
                                <div class="alert alert-danger">
                                    Tu proyecto fue rechazado por un administrador.
                                </div>
                            @endif
                        </div>
                    </div>

                    @if($project->status == 'active' || $project->status == 'inactive')
                        <hr>
                        <h5>Inversiones Recibidas</h5>

                        @if($project->investments->isEmpty())
                            <p class="text-muted">Aún no has recibido inversiones.</p>
                        @else
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Fecha</th>
                                            <th>Inversor</th>
                                            <th>Importe</th>
                                            <th>Estado</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($project->investments as $investment)
                                            <tr>
                                                <td>{{ $investment->created_at->format('d/m/Y H:i') }}</td>
                                                <td>{{ $investment->user->name }}</td>
                                                <td><strong>€{{ number_format($investment->amount, 2) }}</strong></td>
                                                <td>
                                                    <span class="badge bg-{{ $investment->status == 'invested' ? 'success' : 'warning' }}">
                                                        {{ $investment->status == 'invested' ? 'Invertido' : 'Reembolsado' }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="2" class="text-end"><strong>Total:</strong></td>
                                            <td colspan="2">
                                                <strong>€{{ number_format($project->investments->where('status', 'invested')->sum('amount'), 2) }}</strong>
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

