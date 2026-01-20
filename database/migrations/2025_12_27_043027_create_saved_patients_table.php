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
        Schema::create('saved_patients', function (Blueprint $table) {
            $table->id();
            // Comentado porque la tabla users no existe en este sistema
            // $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->unsignedBigInteger('user_id');
            $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');
            $table->timestamps();

            $table->unique(['user_id', 'patient_id']);
            $table->index('user_id');
            $table->index('patient_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('saved_patients');
    }
};
