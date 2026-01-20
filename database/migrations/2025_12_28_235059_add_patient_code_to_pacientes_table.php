<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Verificar si la columna ya existe
        if (! Schema::hasColumn('pacientes', 'patient_code')) {
            Schema::table('pacientes', function (Blueprint $table) {
                $table->string('patient_code')->nullable()->after('id');
            });

            // Generar patient_code para registros existentes si los hay
            $patients = DB::table('pacientes')->get();
            foreach ($patients as $patient) {
                if (! isset($patient->patient_code) || ! $patient->patient_code) {
                    DB::table('pacientes')
                        ->where('id', $patient->id)
                        ->update(['patient_code' => 'PAT-'.str_pad($patient->id, 6, '0', STR_PAD_LEFT)]);
                }
            }

            // Agregar índice único después de poblar los datos
            Schema::table('pacientes', function (Blueprint $table) {
                $table->unique('patient_code');
            });

            // Ahora hacer patient_code NOT NULL
            Schema::table('pacientes', function (Blueprint $table) {
                $table->string('patient_code')->nullable(false)->change();
            });
        } else {
            // Si la columna existe pero no tiene índice único, agregarlo
            $indexes = DB::select("SHOW INDEX FROM pacientes WHERE Column_name = 'patient_code' AND Non_unique = 0");
            if (empty($indexes)) {
                Schema::table('pacientes', function (Blueprint $table) {
                    $table->unique('patient_code');
                });
            }

            // Asegurar que los registros existentes tengan patient_code
            $patients = DB::table('pacientes')->whereNull('patient_code')->orWhere('patient_code', '')->get();
            foreach ($patients as $patient) {
                DB::table('pacientes')
                    ->where('id', $patient->id)
                    ->update(['patient_code' => 'PAT-'.str_pad($patient->id, 6, '0', STR_PAD_LEFT)]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('pacientes', 'patient_code')) {
            Schema::table('pacientes', function (Blueprint $table) {
                $table->dropUnique(['patient_code']);
                $table->dropColumn('patient_code');
            });
        }
    }
};
