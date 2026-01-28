<?php
namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Investment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class InvestmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Project::where('status', 'active');

        // Filtros opcionales
        if ($request->has('min_funding')) {
            $query->where('min_funding', '>=', $request->min_funding);
        }

        if ($request->has('max_funding')) {
            $query->where('max_funding', '<=', $request->max_funding);
        }

        $projects = $query->with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('investor.projects.index', compact('projects'));
    }

    public function show(Project $project)
    {
        if ($project->status !== 'active') {
            return redirect()->route('investor.projects.index')
                ->with('error', 'Este proyecto no está activo.');
        }

        $project->load('user', 'investments');

        return view('investor.projects.show', compact('project'));
    }
}
