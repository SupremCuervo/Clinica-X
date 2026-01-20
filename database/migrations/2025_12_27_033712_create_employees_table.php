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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->onDelete('cascade');
            $table->string('specialty');
            $table->string('professional_license')->nullable();
            $table->string('rfc')->nullable();
            $table->string('curp')->nullable();
            $table->string('max_education_level')->nullable();
            $table->integer('graduation_year')->nullable();
            $table->text('postgraduate_certifications')->nullable();
            $table->integer('years_of_experience')->nullable();
            $table->text('specific_experience')->nullable();
            $table->text('therapeutic_approach')->nullable();
            $table->text('publications_research')->nullable();
            $table->string('consultation_schedule')->nullable();
            $table->string('office_location')->nullable();
            $table->string('employee_number')->unique()->nullable();
            $table->timestamps();

            $table->index('user_id');
            $table->index('specialty');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
