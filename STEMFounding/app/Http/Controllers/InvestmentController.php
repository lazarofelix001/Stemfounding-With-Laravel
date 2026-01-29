<?php
namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Investment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class InvestmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Project::where('status', 'active');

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

    public function invest(Request $request, Project $project)
    {
        if ($project->status !== 'active') {
            return redirect()->back()->with('error', 'Este proyecto no está activo.');
        }

        $validated = $request->validate([
            'amount' => 'required|numeric|min:1',
        ]);

        $amount = $validated['amount'];
        $user = Auth::user();

        if ($user->wallet < $amount) {
            return redirect()->back()
                ->with('error', 'No tienes suficiente saldo en tu monedero.');
        }

        if (($project->current_funding + $amount) > $project->max_funding) {
            $available = $project->max_funding - $project->current_funding;
            return redirect()->back()
                ->with('error', "Solo puedes invertir hasta €" . number_format($available, 2));
        }

        DB::beginTransaction();
        try {
            $user->decrement('wallet', $amount);

            $project->increment('current_funding', $amount);

            Investment::create([
                'user_id' => $user->id,
                'project_id' => $project->id,
                'amount' => $amount,
                'status' => 'invested',
            ]);

            if ($project->current_funding >= $project->max_funding) {
                $project->update(['status' => 'inactive']);

                // Transferir fondos al emprendedor si alcanzó el mínimo
                if ($project->hasReachedMinimum()) {
                    $project->user->increment('wallet', $project->current_funding);
                }
            }

            DB::commit();

            return redirect()->route('investor.investments.index')
                ->with('success', '¡Inversión realizada exitosamente!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Hubo un error al procesar la inversión.');
        }
    }

     public function myInvestments()
    {
        $investments = Auth::user()->investments()
            ->with('project.user')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('investor.investments.index', compact('investments'));
    }

    public function addFunds(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1',
        ]);

        Auth::user()->increment('wallet', $validated['amount']);

        return redirect()->back()
            ->with('success', '€' . number_format($validated['amount'], 2) . ' añadidos a tu monedero.');
    }
    public function withdrawFunds(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1',
        ]);

        $amount = $validated['amount'];
        $user = Auth::user();

        if ($user->wallet < $amount) {
            return redirect()->back()
                ->with('error', 'No tienes suficiente saldo.');
        }

        $user->decrement('wallet', $amount);

        return redirect()->back()
            ->with('success', '€' . number_format($amount, 2) . ' retirados de tu monedero.');
    }

}
