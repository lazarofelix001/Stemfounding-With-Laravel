<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectUpdate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 'all');

        $query = Auth::user()->projects();

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $projects = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('entrepreneur.projects.index', compact('projects', 'status'));
    }

    public function create()
    {
        $activeCount = Auth::user()->projects()
            ->whereIn('status', ['active', 'pending'])
            ->count();

        if ($activeCount >= 2) {
            return redirect()->route('entrepreneur.projects.index')
                ->with('error', 'Ya tienes 2 proyectos activos/pendientes. No puedes crear más.');
        }

        return view('entrepreneur.projects.create');
    }

    public function store(Request $request)
    {
        $activeCount = Auth::user()->projects()
            ->whereIn('status', ['active', 'pending'])
            ->count();

        if ($activeCount >= 2) {
            return redirect()->route('entrepreneur.projects.index')
                ->with('error', 'Ya tienes 2 proyectos activos/pendientes.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image_url' => 'required|url',
            'video_url' => 'nullable|url',
            'min_funding' => 'required|numeric|min:1',
            'max_funding' => 'required|numeric|min:1|gt:min_funding',
            'deadline' => 'required|date|after:today',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['status'] = 'pending';
        $project = Project::create($validated);

        ProjectUpdate::create([
            'project_id' => $project->id,
            'user_id' => Auth::id(),
            'type' => 'created',
            'description' => 'Proyecto creado',
            'changes' => null,
        ]);

        return redirect()->route('entrepreneur.projects.index')
            ->with('success', 'Proyecto creado exitosamente. Está pendiente de aprobación.');
    }

    public function show(Project $project)
    {
        if ($project->user_id !== Auth::id()) {
            abort(403);
        }

        return view('entrepreneur.projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        if ($project->user_id !== Auth::id()) {
            abort(403);
        }

        if (!$this->canEdit($project)) {
            return redirect()->route('entrepreneur.projects.show', $project)
                ->with('error', 'No puedes editar este proyecto. Solo se pueden editar proyectos pendientes o activos sin inversiones.');
        }

        return view('entrepreneur.projects.edit', compact('project'));
    }


    public function update(Request $request, Project $project)
    {
        if ($project->user_id !== Auth::id()) {
            abort(403);
        }

        if (!$this->canEdit($project)) {
            return redirect()->route('entrepreneur.projects.show', $project)
                ->with('error', 'No puedes editar este proyecto.');
        }

        $validated = $request->validate([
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
            $changes = [];

            if ($project->title !== $validated['title']) {
                $changes['title'] = ['old' => $project->title, 'new' => $validated['title']];
            }
            if ($project->description !== $validated['description']) {
                $changes['description'] = ['old' => $project->description, 'new' => $validated['description']];
            }
            if ($project->image_url !== $validated['image_url']) {
                $changes['image_url'] = ['old' => $project->image_url, 'new' => $validated['image_url']];
            }
            if ($project->min_funding != $validated['min_funding']) {
                $changes['min_funding'] = ['old' => $project->min_funding, 'new' => $validated['min_funding']];
            }
            if ($project->max_funding != $validated['max_funding']) {
                $changes['max_funding'] = ['old' => $project->max_funding, 'new' => $validated['max_funding']];
            }

            $project->update($validated);

            if (!empty($changes)) {
                ProjectUpdate::create([
                    'project_id' => $project->id,
                    'user_id' => Auth::id(),
                    'type' => 'edited',
                    'description' => 'Proyecto editado',
                    'changes' => $changes,
                ]);
            }

            DB::commit();

            return redirect()->route('entrepreneur.projects.show', $project)
                ->with('success', 'Proyecto actualizado exitosamente.');

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->with('error', 'Error al actualizar el proyecto.');
        }
    }

    public function destroy(Project $project)
    {
        if ($project->user_id !== Auth::id()) {
            abort(403);
        }

        if (!$this->canDelete($project)) {
            return redirect()->route('entrepreneur.projects.show', $project)
                ->with('error', 'No puedes eliminar este proyecto. Solo se pueden eliminar proyectos pendientes o rechazados.');
        }

        $project->delete();

        return redirect()->route('entrepreneur.projects.index')
            ->with('success', 'Proyecto eliminado exitosamente.');
    }

    public function finalize(Project $project)
    {
        if ($project->user_id !== Auth::id()) {
            abort(403);
        }

        if ($project->status !== 'active') {
            return redirect()->back()
                ->with('error', 'Solo puedes finalizar proyectos activos.');
        }

        if ($project->current_funding < $project->min_funding) {
            return redirect()->back()
                ->with('error', 'No puedes finalizar el proyecto sin haber alcanzado el mínimo de financiación.');
        }

        DB::beginTransaction();
        try {
            $project->user->increment('wallet', $project->current_funding);

            $project->update(['status' => 'inactive']);

            ProjectUpdate::create([
                'project_id' => $project->id,
                'user_id' => Auth::id(),
                'type' => 'finalized',
                'description' => 'Proyecto finalizado exitosamente',
                'changes' => [
                'funds_transferred' => $project->current_funding,
                ],
            ]);

            DB::commit();

            return redirect()->route('entrepreneur.projects.show', $project)
                ->with('success', '¡Proyecto finalizado exitosamente! €' . number_format($project->current_funding, 2) . ' transferidos a tu monedero.');

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->with('error', 'Hubo un error al finalizar el proyecto.');
        }
    }

    private function canEdit(Project $project)
    {
        if ($project->status === 'pending') {
            return true;
        }

        if ($project->status === 'active' && $project->investments->count() === 0) {
            return true;
        }

        return false;
    }

    private function canDelete(Project $project)
    {
        return in_array($project->status, ['pending', 'rejected']);
    }
}

