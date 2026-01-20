<?php

namespace Database\Seeders;

use App\Models\Treatment;
use Illuminate\Database\Seeder;

class TreatmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $treatments = [
            [
                'name' => 'Terapia Física',
                'description' => 'Rehabilitación física y recuperación de movilidad',
            ],
            [
                'name' => 'Terapia Ocupacional',
                'description' => 'Mejora de habilidades para actividades diarias',
            ],
            [
                'name' => 'Terapia del Lenguaje',
                'description' => 'Tratamiento de problemas de comunicación y lenguaje',
            ],
            [
                'name' => 'Terapia Psicológica',
                'description' => 'Apoyo emocional y tratamiento psicológico',
            ],
            [
                'name' => 'Terapia Respiratoria',
                'description' => 'Tratamiento de problemas respiratorios',
            ],
        ];

        foreach ($treatments as $treatment) {
            Treatment::create($treatment);
        }
    }
}
