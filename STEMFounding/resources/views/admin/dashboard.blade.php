@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <h2 class="mb-4">Panel de Administración</h2>

            <div class="row">
                <div class="col-md-3 mb-3">
                    <div class="card text-white bg-warning">
                        <div class="card-body">
                            <h5 class="card-title">Proyectos Pendientes</h5>
                            <h2>{{ $pendingProjects }}</h2>
                            <a href="{{ route('admin.projects.pending') }}" class="btn btn-light btn-sm">Ver</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="card text-white bg-success">
                        <div class="card-body">
                            <h5 class="card-title">Proyectos Activos</h5>
                            <h2>{{ $activeProjects }}</h2>
                            <a href="{{ route('admin.projects.index') }}" class="btn btn-light btn-sm">Ver</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="card text-white bg-primary">
                        <div class="card-body">
                            <h5 class="card-title">Total Usuarios</h5>
                            <h2>{{ $totalUsers }}</h2>
                            <a href="{{ route('admin.users.index') }}" class="btn btn-light btn-sm">Ver</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="card text-white bg-danger">
                        <div class="card-body">
                            <h5 class="card-title">Usuarios Baneados</h5>
                            <h2>{{ $bannedUsers }}</h2>
                            <a href="{{ route('admin.users.index') }}" class="btn btn-light btn-sm">Ver</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mt-4">
                <div class="card-header">Accesos Rápidos</div>
                <div class="card-body">
                    <a href="{{ route('admin.projects.pending') }}" class="btn btn-warning me-2">Revisar Proyectos Pendientes</a>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-primary me-2">Gestionar Usuarios</a>
                    <a href="{{ route('admin.projects.index') }}" class="btn btn-success">Ver Todos los Proyectos</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
