<?php

namespace App\Console\Commands;

use App\Models\Patient;
use Illuminate\Console\Command;

class CheckPatients extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'patients:check {query?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Verifica los pacientes en la base de datos';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Verificando pacientes en la base de datos...');
        $this->newLine();

        $total = Patient::count();

        if ($total === 0) {
            $this->warn('No hay pacientes en la base de datos.');

            return Command::SUCCESS;
        }

        $this->info("Total de pacientes: {$total}");
        $this->newLine();

        $patients = Patient::orderBy('id')->get();

        $headers = ['ID', 'Código', 'Nombre Completo', 'Edad', 'Género', 'Estado', 'Responsable ID'];
        $rows = [];

        foreach ($patients as $patient) {
            $rows[] = [
                $patient->id,
                $patient->patient_code ?? 'N/A',
                $patient->full_name ?? 'N/A',
                $patient->age ?? 'N/A',
                $patient->gender ?? 'N/A',
                $patient->status ?? 'N/A',
                $patient->responsible_employee_id ?? 'N/A',
            ];
        }

        $this->table($headers, $rows);

        // Si se proporciona un query, buscar
        $query = $this->argument('query');
        if ($query) {
            $this->newLine();
            $this->info("Buscando pacientes con: '{$query}'");
            $this->newLine();

            $searchQuery = Patient::query();

            if (is_numeric($query) && ctype_digit($query)) {
                $searchQuery->where('id', (int) $query);
            } else {
                $searchQuery->where(function ($q) use ($query) {
                    $q->where('full_name', 'like', "%{$query}%")
                        ->orWhere('patient_code', 'like', "%{$query}%");
                    if (is_numeric($query)) {
                        $q->orWhere('id', (int) $query);
                    }
                });
            }

            $results = $searchQuery->get();

            if ($results->count() === 0) {
                $this->warn("No se encontraron pacientes con '{$query}'");
            } else {
                $this->info("Resultados encontrados: {$results->count()}");
                $this->newLine();

                $headers = ['ID', 'Código', 'Nombre Completo', 'Edad', 'Género', 'Estado'];
                $rows = [];

                foreach ($results as $patient) {
                    $rows[] = [
                        $patient->id,
                        $patient->patient_code ?? 'N/A',
                        $patient->full_name ?? 'N/A',
                        $patient->age ?? 'N/A',
                        $patient->gender ?? 'N/A',
                        $patient->status ?? 'N/A',
                    ];
                }

                $this->table($headers, $rows);
            }
        } else {
            $this->newLine();
            $this->info('Búsqueda de ejemplo:');
            $this->line('  - Por ID: php artisan patients:check 1');
            $this->line('  - Por nombre: php artisan patients:check edgb');
            $this->line('  - Por código: php artisan patients:check PAT-000001');
        }

        return Command::SUCCESS;
    }
}
