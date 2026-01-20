<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Verificar si la tabla patients existe
        if (Schema::hasTable('patients')) {
            // Renombrar la tabla usando SQL directo
            DB::statement('RENAME TABLE `patients` TO `pacientes`');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Verificar si la tabla pacientes existe
        if (Schema::hasTable('pacientes')) {
            // Renombrar la tabla de vuelta
            DB::statement('RENAME TABLE `pacientes` TO `patients`');
        }
    }
};
