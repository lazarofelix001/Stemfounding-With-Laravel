@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Mis Inversiones</span>
                    <a href="{{ route('investor.projects.index') }}" class="btn btn-primary btn-sm">Ver Proyectos</a>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if($investments->isEmpty())
                        <p class="text-muted">No has realizado ninguna inversión todavía.</p>
                        <a href="{{ route('investor.projects.index') }}" class="btn btn-primary">Explorar Proyectos</a>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Fecha</th>
                                        <th>Proyecto</th>
                                        <th>Emprendedor</th>
                                        <th>Cantidad</th>
                                        <th>Estado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($investments as $investment)
                                        <tr>
                                            <td>{{ $investment->created_at->format('d/m/Y H:i') }}</td>
                                            <td>
                                                <strong>{{ $investment->project->title }}</strong><br>
                                                <small class="text-muted">
                                                    Estado:
                                                    <span class="badge bg-{{ $investment->project->status == 'active' ? 'success' : 'secondary' }}">
                                                        {{ ucfirst($investment->project->status) }}
                                                    </span>
                                                </small>
                                            </td>
                                            <td>{{ $investment->project->user->name }}</td>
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
                                        <td colspan="3" class="text-end"><strong>Total Invertido:</strong></td>
                                        <td colspan="2">
                                            <strong>€{{ number_format($investments->where('status', 'invested')->sum('amount'), 2) }}</strong>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <div class="d-flex justify-content-center mt-3">
                            {{ $investments->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
