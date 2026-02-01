<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectUpdate;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class ApiProjectController extends Controller
{

    public function index(Request $request): JsonResponse
    {
        $query = Project::with('user:id,name');

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('search')) {
            $query->where('title', 'like', "%{$request->search}%");
        }

        $projects = $query->orderBy('created_at', 'desc')->paginate(10);

        return response()->json([
            'success' => true,
            'data' => $projects->items(),
            'pagination' => [
                'total' => $projects->total(),
                'per_page' => $projects->perPage(),
                'current_page' => $projects->currentPage(),
                'last_page' => $projects->lastPage(),
            ],
        ]);
    }


    public function byEntrepreneur(int $userId): JsonResponse
    {
        $projects = Project::where('user_id', $userId)
            ->with('user:id,name')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $projects,
        ]);
    }

    public function show(Project $project): JsonResponse
    {
        $project->load('user:id,name', 'investments.user:id,name', 'updates');

        return response()->json([
            'success' => true,
            'data' => $project,
        ]);
    }
    public function store(Request $request): JsonResponse
    {
        if (!$request->has('user_id')) {
            return response()->json([
                'success' => false,
                'message' => 'Se requiere user_id.',
            ], 422);
        }

        $activeCount = Project::where('user_id', $request->user_id)
            ->whereIn('status', ['active', 'pending'])
            ->count();

        if ($activeCount >= 2) {
            return response()->json([
                'success' => false,
                'message' => 'Ya tienes 2 proyectos activos/pendientes. No puedes crear más.',
            ], 422);
        }

        $validated = $request->validate([
            'user_id' => 'required|numeric|exists:users,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image_url' => 'required|url',
            'video_url' => 'nullable|url',
            'min_funding' => 'required|numeric|min:1',
            'max_funding' => 'required|numeric|min:1|gt:min_funding',
            'deadline' => 'required|date|after:today',
        ]);

        DB::beginTransaction();
        try {
            $validated['status'] = 'pending';

            $project = Project::create($validated);

            ProjectUpdate::create([
                'project_id' => $project->id,
                'user_id' => $validated['user_id'],
                'type' => 'created',
                'description' => 'Proyecto creado desde API',
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Proyecto creado exitosamente.',
                'data' => $project->load('user:id,name'),
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al crear el proyecto.',
            ], 500);
        }
    }

    public function update(Request $request, Project $project): JsonResponse
    {
        if (!$request->has('user_id')) {
            return response()->json([
                'success' => false,
                'message' => 'Se requiere user_id.',
            ], 422);
        }

        if ($project->user_id != $request->user_id) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permiso para editar este proyecto.',
            ], 403);
        }

        if ($project->status !== 'pending' && !($project->status === 'active' && $project->investments->count() === 0)) {
            return response()->json([
                'success' => false,
                'message' => 'No se puede editar este proyecto.',
            ], 422);
        }

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'image_url' => 'sometimes|required|url',
            'video_url' => 'nullable|url',
            'min_funding' => 'sometimes|required|numeric|min:1',
            'max_funding' => 'sometimes|required|numeric|min:1|gt:min_funding',
            'deadline' => 'sometimes|required|date|after:today',
        ]);

        DB::beginTransaction();
        try {
            $changes = [];
            foreach ($validated as $key => $value) {
                if ($project->$key != $value) {
                    $changes[$key] = ['old' => $project->$key, 'new' => $value];
                }
            }

            $project->update($validated);

            if (!empty($changes)) {
                ProjectUpdate::create([
                    'project_id' => $project->id,
                    'user_id' => $request->user_id,
                    'type' => 'edited',
                    'description' => 'Proyecto editado desde API',
                    'changes' => $changes,
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Proyecto actualizado exitosamente.',
                'data' => $project->load('user:id,name'),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar el proyecto.',
            ], 500);
        }
    }

    public function destroy(Request $request, Project $project): JsonResponse
    {
        // Validar que se envía user_id
        if (!$request->has('user_id')) {
            return response()->json([
                'success' => false,
                'message' => 'Se requiere user_id.',
            ], 422);
        }

        // Verificar que el usuario es el dueño
        if ($project->user_id != $request->user_id) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permiso para eliminar este proyecto.',
            ], 403);
        }

        // Solo eliminar proyectos pendientes o rechazados
        if (!in_array($project->status, ['pending', 'rejected'])) {
            return response()->json([
                'success' => false,
                'message' => 'Solo se pueden eliminar proyectos pendientes o rechazados.',
            ], 422);
        }

        $project->delete();

        return response()->json([
            'success' => true,
            'message' => 'Proyecto eliminado exitosamente.',
        ]);
    }
}
