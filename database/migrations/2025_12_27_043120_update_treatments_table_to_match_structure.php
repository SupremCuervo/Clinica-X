<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Primero eliminar la restricción de foreign key de pacientes si existe
        if (Schema::hasColumn('pacientes', 'treatment_id')) {
            Schema::table('pacientes', function (Blueprint $table) {
                $table->dropForeign(['treatment_id']);
                $table->dropColumn('treatment_id');
            });
        }

        // Eliminar unique constraint de name si existe
        Schema::table('treatments', function (Blueprint $table) {
            $table->dropUnique(['name']);
        });

        Schema::table('treatments', function (Blueprint $table) {
            // Eliminar campos antiguos
            $table->dropColumn(['name', 'description']);

            // Agregar campos según DATABASE_STRUCTURE.md
            $table->foreignId('patient_id')->after('id')->constrained('pacientes')->onDelete('cascade');
            $table->foreignId('employee_id')->nullable()->after('patient_id')->constrained('employees')->onDelete('set null');
            $table->string('treatment_name')->after('employee_id');
            $table->text('diagnosis')->nullable()->after('treatment_name');
            $table->text('description')->nullable()->after('diagnosis');
            $table->date('start_date')->after('description');
            $table->date('end_date')->nullable()->after('start_date');
            $table->enum('status', ['active', 'completed', 'cancelled'])->default('active')->after('end_date');
            $table->text('notes')->nullable()->after('status');

            $table->index('patient_id');
            $table->index('employee_id');
            $table->index('status');
            $table->index('start_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('treatments', function (Blueprint $table) {
            $table->dropIndex(['patient_id']);
            $table->dropIndex(['employee_id']);
            $table->dropIndex(['status']);
            $table->dropIndex(['start_date']);

            $table->dropColumn([
                'patient_id',
                'employee_id',
                'treatment_name',
                'diagnosis',
                'description',
                'start_date',
                'end_date',
                'status',
                'notes',
            ]);

            $table->string('name')->unique();
            $table->text('description')->nullable();
        });

        // Restaurar foreign key en pacientes
        Schema::table('pacientes', function (Blueprint $table) {
            $table->foreignId('treatment_id')->constrained('treatments')->onDelete('cascade');
        });
    }
};
