<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class PublicController extends Controller
{

    public function index()
    {
        $featuredProjects = Project::where('status', 'active')
            ->orderBy('current_funding', 'desc')
            ->take(5)
            ->get();

        $activeProjects = Project::where('status', 'active')
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(9);

        return view('public.home', compact('featuredProjects', 'activeProjects'));
    }


    public function show(Project $project)
    {
        if ($project->status !== 'active') {
            return redirect()->route('public.home')
                ->with('error', 'Este proyecto no está disponible.');
        }

        $project->load('user', 'investments');

        return view('public.project-detail', compact('project'));
    }


    public function projects(Request $request)
    {
        $query = Project::where('status', 'active')->with('user');

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $projects = $query->orderBy('created_at', 'desc')->paginate(12);

        return view('public.projects', compact('projects'));
    }
}
