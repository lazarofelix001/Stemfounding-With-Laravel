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
}
