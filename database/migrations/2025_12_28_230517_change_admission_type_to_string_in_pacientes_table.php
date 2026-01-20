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
        // Primero convertir los valores enum existentes a string
        DB::statement('ALTER TABLE `pacientes` MODIFY COLUMN `admission_type` VARCHAR(255) NULL');

        // Convertir valores existentes de enum a string
        DB::statement("UPDATE `pacientes` SET `admission_type` = 'voluntary' WHERE `admission_type` = 'voluntary'");
        DB::statement("UPDATE `pacientes` SET `admission_type` = 'involuntary' WHERE `admission_type` = 'involuntary'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Convertir de vuelta a enum
        // Primero convertir los valores múltiples a un solo valor (tomar el primero)
        DB::statement("UPDATE `pacientes` SET `admission_type` = SUBSTRING_INDEX(`admission_type`, ',', 1) WHERE `admission_type` LIKE '%,%'");

        Schema::table('pacientes', function (Blueprint $table) {
            $table->enum('admission_type', ['voluntary', 'involuntary'])->nullable()->change();
        });
    }
};
