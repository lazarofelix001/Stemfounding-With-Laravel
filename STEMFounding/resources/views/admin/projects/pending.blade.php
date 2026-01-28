@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Proyectos Pendientes de Aprobación</span>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary btn-sm">Volver al Dashboard</a>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    @if($projects->isEmpty())
                        <p class="text-muted">No hay proyectos pendientes de aprobación.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Imagen</th>
                                        <th>Título</th>
                                        <th>Emprendedor</th>
                                        <th>Financiación</th>
                                        <th>Fecha Creación</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($projects as $project)
                                        <tr>
                                            <td>
                                                <img src="{{ $project->image_url }}" alt="{{ $project->title }}" style="width: 80px; height: 60px; object-fit: cover;">
                                            </td>
                                            <td>
                                                <strong>{{ $project->title }}</strong><br>
                                                <small class="text-muted">{{ Str::limit($project->description, 50) }}</small>
                                            </td>
                                            <td>{{ $project->user->name }}</td>
                                            <td>
                                                Min: €{{ number_format($project->min_funding, 2) }}<br>
                                                Max: €{{ number_format($project->max_funding, 2) }}
                                            </td>
                                            <td>{{ $project->created_at->format('d/m/Y') }}</td>
                                            <td>
                                                <form action="{{ route('admin.projects.approve', $project) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('¿Aprobar este proyecto?')">
                                                        Aprobar
                                                    </button>
                                                </form>

                                                <form action="{{ route('admin.projects.reject', $project) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Rechazar este proyecto?')">
                                                        Rechazar
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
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
