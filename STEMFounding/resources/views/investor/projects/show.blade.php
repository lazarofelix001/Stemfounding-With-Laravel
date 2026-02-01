@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>{{ $project->title }}</span>
                    <a href="{{ route('investor.projects.index') }}" class="btn btn-secondary btn-sm">Volver</a>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <div class="row">
                        <div class="col-md-6">
                            <img src="{{ $project->image_url }}" class="img-fluid rounded mb-3" alt="{{ $project->title }}">

                            @if($project->video_url)
                                <a href="{{ $project->video_url }}" target="_blank" class="btn btn-outline-primary mb-3">
                                    Ver Video del Proyecto
                                </a>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <h5>Emprendedor</h5>
                            <p>{{ $project->user->name }}</p>

                            <hr>

                            <h5>Descripción</h5>
                            <p>{{ $project->description }}</p>

                            <hr>

                            <h5>Financiación</h5>
                            <p>
                                <strong>Recaudado:</strong> €{{ number_format($project->current_funding, 2) }}<br>
                                <strong>Mínimo:</strong> €{{ number_format($project->min_funding, 2) }}<br>
                                <strong>Máximo:</strong> €{{ number_format($project->max_funding, 2) }}
                            </p>

                            <div class="progress progress-animated mb-3" style="height: 25px;">
                                <div class="progress-bar bg-success" role="progressbar" style="--progress-width: {{ $project->funding_percentage }}%">
                                    {{ round($project->funding_percentage) }}%
                                </div>
                            </div>

                            <p>
                                <strong>Fecha Límite:</strong> {{ $project->deadline->format('d/m/Y') }}<br>
                                <strong>Inversores:</strong> {{ $project->investments->count() }}
                            </p>

                            <hr>

                            <div class="alert alert-info">
                                <strong>Tu Monedero:</strong> €{{ number_format(Auth::user()->wallet, 2) }}
                            </div>

                            @php
                                $remainingFunding = $project->max_funding - $project->current_funding;
                            @endphp

                            @if($remainingFunding > 0)
                                <form action="{{ route('investor.projects.invest', $project) }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="amount" class="form-label">Cantidad a Invertir (€)</label>
                                        <input type="number"
                                               step="0.01"
                                               class="form-control @error('amount') is-invalid @enderror"
                                               id="amount"
                                               name="amount"
                                               min="1"
                                               max="{{ min(Auth::user()->wallet, $remainingFunding) }}"
                                               required>
                                        <small class="text-muted">
                                            Disponible para invertir: €{{ number_format(min(Auth::user()->wallet, $remainingFunding), 2) }}
                                        </small>
                                        @error('amount')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <button type="submit" class="btn btn-success btn-lg w-100" id="investBtn" onclick="handleInvest(this)">
                                        Invertir Ahora
                                    </button>
                                </form>

                                @if(Auth::user()->wallet == 0)
                                    <div class="alert alert-warning mt-3">
                                        No tienes fondos. <a href="{{ route('investor.wallet') }}">Añade dinero a tu monedero</a>
                                    </div>
                                @endif
                            @else
                                <div class="alert alert-success">
                                    Este proyecto ha alcanzado su objetivo máximo de financiación.
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function handleInvest(form) {
    const btn = form.querySelector('button[type="submit"]');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner"></span> Procesando...';
    return true;
}
</script>

@endsection

