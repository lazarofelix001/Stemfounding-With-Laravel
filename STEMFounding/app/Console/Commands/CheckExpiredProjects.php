<?php

namespace App\Console\Commands;

use App\Models\Project;
use App\Models\Investment;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CheckExpiredProjects extends Command
{

    protected $signature = 'projects:check-expired';

    protected $description = 'Verifica proyectos caducados y procesa reembolsos o transferencias';


    public function handle()
    {
        $this->info('Verificando proyectos caducados...');

        $expiredProjects = Project::where('status', 'active')
            ->where('deadline', '<', now())
            ->get();

        if ($expiredProjects->isEmpty()) {
            $this->info('No hay proyectos caducados.');
            return 0;
        }

        foreach ($expiredProjects as $project) {
            $this->processExpiredProject($project);
        }

        $this->info("Procesados {$expiredProjects->count()} proyectos caducados.");
        return 0;
    }

    private function processExpiredProject(Project $project)
    {
        DB::beginTransaction();
        try {
            $this->info("Procesando proyecto: {$project->title}");

            if ($project->current_funding >= $project->min_funding) {
                $project->user->increment('wallet', $project->current_funding);

                $this->info("  ✓ Proyecto exitoso. €{$project->current_funding} transferidos al emprendedor.");
            } else {
                $investments = $project->investments()->where('status', 'invested')->get();

                foreach ($investments as $investment) {
                    $investment->user->increment('wallet', $investment->amount);

                    $investment->update(['status' => 'refunded']);

                    $this->info("  ✓ €{$investment->amount} reembolsados a {$investment->user->name}");
                }

                $this->warn("  ✗ Proyecto no alcanzó el mínimo. Fondos reembolsados.");
            }

            $project->update(['status' => 'inactive']);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            $this->error("  ✗ Error procesando proyecto: {$e->getMessage()}");
        }
    }
}
