<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Project;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $pendingProjects = Project::where('status', 'pending')->count();
        $activeProjects = Project::where('status', 'active')->count();
        $totalUsers = User::where('role', '!=', 'admin')->count();
        $bannedUsers = User::where('banned', true)->count();

        return view('admin.dashboard', compact('pendingProjects', 'activeProjects', 'totalUsers', 'bannedUsers'));
    }
    public function pendingProjects()
    {
        $projects = Project::where('status', 'pending')
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.projects.pending', compact('projects'));
    }

    public function approveProject(Project $project)
    {
        if ($project->status !== 'pending') {
            return redirect()->back()->with('error', 'Solo se pueden aprobar proyectos pendientes.');
        }

        $project->update(['status' => 'active']);

        return redirect()->route('admin.projects.pending')
            ->with('success', 'Proyecto aprobado exitosamente.');
    }

    public function rejectProject(Project $project)
    {
        if ($project->status !== 'pending') {
            return redirect()->back()->with('error', 'Solo se pueden rechazar proyectos pendientes.');
        }

        $project->update(['status' => 'rejected']);

        return redirect()->route('admin.projects.pending')
            ->with('success', 'Proyecto rechazado.');
    }
}
