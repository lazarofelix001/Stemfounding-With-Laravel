@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Mi Monedero</span>
                    <a href="{{ route('entrepreneur.projects.index') }}" class="btn btn-secondary btn-sm">Volver a Proyectos</a>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <div class="text-center mb-4">
                        <h2>Saldo Disponible</h2>
                        <h1 class="display-3 text-success">€{{ number_format(Auth::user()->wallet, 2) }}</h1>
                    </div>

                    <hr>

                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <div class="card">
                                <div class="card-header bg-success text-white">
                                    Retirar Fondos
                                </div>
                                <div class="card-body">
                                    <p class="text-muted">
                                        Los fondos provienen de proyectos exitosos que alcanzaron su objetivo mínimo.
                                    </p>

                                    @if(Auth::user()->wallet > 0)
                                        <form action="{{ route('entrepreneur.wallet.withdraw') }}" method="POST">
                                            @csrf
                                            <div class="mb-3">
                                                <label for="amount" class="form-label">Cantidad a Retirar (€)</label>
                                                <input type="number"
                                                       step="0.01"
                                                       class="form-control"
                                                       id="amount"
                                                       name="amount"
                                                       min="1"
                                                       max="{{ Auth::user()->wallet }}"
                                                       required>
                                                <small class="text-muted">Máximo: €{{ number_format(Auth::user()->wallet, 2) }}</small>
                                            </div>
                                            <button type="submit" class="btn btn-success w-100" onclick="handleWallet(this)">
                                                Retirar Dinero
                                            </button>
                                        </form>
                                    @else
                                        <div class="alert alert-info">
                                            No tienes fondos disponibles para retirar. Los fondos se añaden automáticamente cuando tus proyectos alcanzan el objetivo mínimo.
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <h5 class="mt-4">Proyectos Exitosos</h5>
                    @if($successfulProjects->isEmpty())
                        <p class="text-muted">Aún no tienes proyectos exitosos.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Proyecto</th>
                                        <th>Financiación Recaudada</th>
                                        <th>Fecha Finalización</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($successfulProjects as $project)
                                        <tr>
                                            <td>
                                                <a href="{{ route('entrepreneur.projects.show', $project) }}">
                                                    {{ $project->title }}
                                                </a>
                                            </td>
                                            <td><strong>€{{ number_format($project->current_funding, 2) }}</strong></td>
                                            <td>{{ $project->updated_at->format('d/m/Y') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif

                    <div class="alert alert-info mt-4">
                        <strong>Nota:</strong> Las transacciones son simuladas. No se procesará ningún retiro real.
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
