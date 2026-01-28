<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
        Project::create($validated);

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
}
