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
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('patient_code')->unique();
            $table->string('full_name');
            $table->integer('age');
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->string('nationality')->nullable();
            $table->string('marital_status')->nullable();
            $table->string('occupation')->nullable();
            $table->string('religion')->nullable();
            $table->text('address');
            $table->string('phone');
            $table->enum('status', ['active', 'inactive', 'discharged'])->default('active');
            $table->string('admission_type')->nullable();
            $table->date('admission_date')->nullable();
            $table->date('discharge_date')->nullable();
            $table->foreignId('especialista_id')->nullable()->constrained('especialistas')->onDelete('set null');
            $table->string('photo_path')->nullable();
            $table->timestamps();

            $table->index('patient_code');
            $table->index('status');
            $table->index('especialista_id');
            $table->index('admission_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};
