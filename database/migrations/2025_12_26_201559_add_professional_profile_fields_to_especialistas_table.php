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
        Schema::table('especialistas', function (Blueprint $table) {
            // Identificación Personal
            $table->string('nombre_completo')->nullable()->after('name');
            $table->string('cedula_profesional')->nullable()->after('specialty');
            $table->string('rfc')->nullable()->after('cedula_profesional');
            $table->string('curp')->nullable()->after('rfc');

            // Formación Académica
            $table->string('grado_maximo_estudio')->nullable();
            $table->string('ano_titulacion')->nullable();
            $table->text('posgrados_certificaciones')->nullable();

            // Experiencia y Trayectoria
            $table->string('anos_experiencia')->nullable();
            $table->text('experiencia_especifica')->nullable();
            $table->text('enfoque_terapeutico')->nullable();
            $table->text('publicaciones_investigaciones')->nullable();

            // Disponibilidad y Contacto Hospitalario
            $table->text('horario_consulta')->nullable();
            $table->string('ubicacion_consultorio')->nullable();
            $table->string('numero_empleado')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('especialistas', function (Blueprint $table) {
            $table->dropColumn([
                'nombre_completo',
                'cedula_profesional',
                'rfc',
                'curp',
                'grado_maximo_estudio',
                'ano_titulacion',
                'posgrados_certificaciones',
                'anos_experiencia',
                'experiencia_especifica',
                'enfoque_terapeutico',
                'publicaciones_investigaciones',
                'horario_consulta',
                'ubicacion_consultorio',
                'numero_empleado',
            ]);
        });
    }
};
