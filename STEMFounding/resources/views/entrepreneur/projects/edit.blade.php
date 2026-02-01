@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Editar Proyecto</span>
                    <a href="{{ route('entrepreneur.projects.show', $project) }}" class="btn btn-secondary btn-sm">Cancelar</a>
                </div>

                <div class="card-body">
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <div class="alert alert-warning">
                        <strong>Importante:</strong> Los cambios quedarán registrados en el historial del proyecto.
                    </div>

                    <form method="POST" action="{{ route('entrepreneur.projects.update', $project) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="title" class="form-label">Título del Proyecto *</label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror"
                                   id="title" name="title" value="{{ old('title', $project->title) }}" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Descripción *</label>
                            <textarea class="form-control @error('description') is-invalid @enderror"
                                      id="description" name="description" rows="5" required>{{ old('description', $project->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="image_url" class="form-label">URL de Imagen *</label>
                            <input type="url" class="form-control @error('image_url') is-invalid @enderror"
                                   id="image_url" name="image_url" value="{{ old('image_url', $project->image_url) }}" required>
                            @error('image_url')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <img src="{{ $project->image_url }}" class="img-thumbnail mt-2" style="max-width: 200px;" alt="Preview">
                        </div>

                        <div class="mb-3">
                            <label for="video_url" class="form-label">URL de Video (Opcional)</label>
                            <input type="url" class="form-control @error('video_url') is-invalid @enderror"
                                   id="video_url" name="video_url" value="{{ old('video_url', $project->video_url) }}">
                            @error('video_url')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="min_funding" class="form-label">Financiación Mínima (€) *</label>
                                <input type="number" step="0.01" class="form-control @error('min_funding') is-invalid @enderror"
                                       id="min_funding" name="min_funding" value="{{ old('min_funding', $project->min_funding) }}" required>
                                @error('min_funding')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="max_funding" class="form-label">Financiación Máxima (€) *</label>
                                <input type="number" step="0.01" class="form-control @error('max_funding') is-invalid @enderror"
                                       id="max_funding" name="max_funding" value="{{ old('max_funding', $project->max_funding) }}" required>
                                @error('max_funding')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="deadline" class="form-label">Fecha Límite *</label>
                            <input type="date" class="form-control @error('deadline') is-invalid @enderror"
                                   id="deadline" name="deadline" value="{{ old('deadline', $project->deadline->format('Y-m-d')) }}" required>
                            @error('deadline')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                            <a href="{{ route('entrepreneur.projects.show', $project) }}" class="btn btn-secondary">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
