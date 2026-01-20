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
        // Mantener ambas tablas: medical_histories para historial de consultas
        // y crear medical_records para información médica completa del paciente
        // (1:1 relación con patient)

        Schema::create('medical_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->unique()->constrained('pacientes')->onDelete('cascade');
            $table->text('admission_reason');
            $table->text('chronic_diseases')->nullable();
            $table->text('previous_surgeries')->nullable();
            $table->text('allergies')->nullable();
            $table->text('current_medications')->nullable();
            $table->text('psychiatric_history')->nullable();
            $table->text('family_diseases')->nullable();
            $table->timestamps();

            $table->index('patient_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medical_records');
    }
};
