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
        Schema::create('medical_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');
            $table->date('date');
            $table->text('description');
            // Usar employee_id para referenciar al terapeuta (employee)
            $table->foreignId('employee_id')->nullable()->constrained('employees')->onDelete('set null');
            // Mantener especialista_id para compatibilidad con código existente, pero sin foreign key
            $table->unsignedBigInteger('especialista_id')->nullable();
            $table->string('consultation_type')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medical_histories');
    }
};
