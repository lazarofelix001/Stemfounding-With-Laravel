@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Todos los Proyectos</span>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary btn-sm">Volver al Dashboard</a>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Título</th>
                                    <th>Emprendedor</th>
                                    <th>Estado</th>
                                    <th>Financiación</th>
                                    <th>Fecha Límite</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($projects as $project)
                                    <tr>
                                        <td>{{ $project->id }}</td>
                                        <td>{{ $project->title }}</td>
                                        <td>{{ $project->user->name }}</td>
                                        <td>
                                            <span class="badge bg-{{ $project->status == 'active' ? 'success' : ($project->status == 'pending' ? 'warning' : ($project->status == 'rejected' ? 'danger' : 'secondary')) }}">
                                                {{ ucfirst($project->status) }}
                                            </span>
                                        </td>
                                        <td>€{{ number_format($project->current_funding, 2) }} / €{{ number_format($project->max_funding, 2) }}</td>
                                        <td>{{ $project->deadline->format('d/m/Y') }}</td>
                                        <td>
                                            @if($project->status === 'active')
                                                <form action="{{ route('admin.projects.deactivate', $project) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-warning btn-sm" onclick="return confirm('¿Desactivar este proyecto? Los fondos serán devueltos.')">
                                                        Desactivar
                                                    </button>
                                                </form>
                                            @else
                                                <small class="text-muted">No disponible</small>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-center mt-3">
                        {{ $projects->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
