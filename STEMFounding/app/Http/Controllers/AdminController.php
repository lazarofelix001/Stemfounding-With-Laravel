<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Project;
use Illuminate\Http\Request;
use App\Models\ProjectUpdate;
use Illuminate\Support\Facades\DB;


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

        ProjectUpdate::create([
            'project_id' => $project->id,
            'user_id' => Auth::id(),
            'type' => 'status_changed',
            'description' => 'Proyecto aprobado por administrador',
            'changes' => [
                'status' => ['old' => 'pending', 'new' => 'active'],
            ],
        ]);

        DB::commit();

        return redirect()->route('admin.projects.pending')
            ->with('success', 'Proyecto aprobado exitosamente.');
    }

    public function rejectProject(Project $project)
    {
        if ($project->status !== 'pending') {
            return redirect()->back()->with('error', 'Solo se pueden rechazar proyectos pendientes.');
        }

        $project->update(['status' => 'rejected']);

        ProjectUpdate::create([
            'project_id' => $project->id,
            'user_id' => Auth::id(),
            'type' => 'status_changed',
            'description' => 'Proyecto rechazado por administrador',
            'changes' => [
                'status' => ['old' => 'pending', 'new' => 'rejected'],
            ],
        ]);

        DB::commit();

        return redirect()->route('admin.projects.pending')
            ->with('success', 'Proyecto rechazado.');
    }

    public function allProjects()
    {
        $projects = Project::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.projects.index', compact('projects'));
    }

    public function deactivateProject(Project $project)
    {
        if ($project->status !== 'active') {
            return redirect()->back()->with('error', 'Solo se pueden desactivar proyectos activos.');
        }

        $project->update(['status' => 'inactive']);

        return redirect()->back()
            ->with('success', 'Proyecto desactivado. Los fondos serán devueltos a los inversores.');
    }

    public function users()
    {
        $users = User::where('role', '!=', 'admin')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    public function banUser(User $user)
    {
        if ($user->role === 'admin') {
            return redirect()->back()->with('error', 'No puedes banear a un administrador.');
        }

        $user->update(['banned' => true]);

        return redirect()->back()
            ->with('success', 'Usuario baneado exitosamente.');
    }

    public function unbanUser(User $user)
    {
        $user->update(['banned' => false]);

        return redirect()->back()
            ->with('success', 'Usuario desbaneado exitosamente.');
    }
}
