<?php

namespace Database\Seeders;

use App\Models\Patient;
use App\Models\Treatment;
use Illuminate\Database\Seeder;

class PatientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Obtener o crear un tratamiento
        $treatment = Treatment::first();

        if (! $treatment) {
            $treatment = Treatment::create([
                'name' => 'Terapia General',
                'description' => 'Tratamiento general',
            ]);
        }

        // Crear paciente de prueba
        $patient = Patient::firstOrCreate(
            ['name' => 'Juan Pérez'],
            [
                'age' => 35,
                'state' => 'activo',
                'treatment_id' => $treatment->id,
            ]
        );

        $this->command->info("Paciente creado: ID {$patient->id} - {$patient->name}");
    }
}
