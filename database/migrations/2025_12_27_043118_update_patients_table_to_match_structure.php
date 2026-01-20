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
        // Primero agregar nuevos campos
        Schema::table('patients', function (Blueprint $table) {
            $table->string('patient_code')->unique()->nullable()->after('id');
            $table->enum('gender', ['male', 'female', 'other'])->nullable()->after('age');
            $table->string('nationality')->nullable()->after('gender');
            $table->string('marital_status')->nullable()->after('nationality');
            $table->string('occupation')->nullable()->after('marital_status');
            $table->string('religion')->nullable()->after('occupation');
            $table->text('address')->nullable()->after('religion');
            $table->string('phone')->nullable()->after('address');
            $table->enum('admission_type', ['voluntary', 'involuntary'])->nullable()->after('phone');
            $table->date('admission_date')->nullable()->after('admission_type');
            $table->date('discharge_date')->nullable()->after('admission_date');
        });

        // Generar patient_code para registros existentes
        $patients = DB::table('patients')->get();
        foreach ($patients as $patient) {
            DB::table('patients')
                ->where('id', $patient->id)
                ->update(['patient_code' => 'PAT-'.str_pad($patient->id, 6, '0', STR_PAD_LEFT)]);
        }

        // Ahora hacer patient_code NOT NULL
        Schema::table('patients', function (Blueprint $table) {
            $table->string('patient_code')->unique()->change();
        });

        // Agregar full_name y copiar datos de name
        Schema::table('patients', function (Blueprint $table) {
            $table->string('full_name')->after('patient_code');
        });

        // Copiar datos de name a full_name
        DB::statement('UPDATE patients SET full_name = name');

        // Eliminar name y hacer full_name NOT NULL
        Schema::table('patients', function (Blueprint $table) {
            $table->dropColumn('name');
            $table->string('full_name')->nullable(false)->change();
        });

        // Agregar status y migrar datos
        Schema::table('patients', function (Blueprint $table) {
            $table->enum('status', ['active', 'inactive', 'discharged'])->default('active')->after('discharge_date');
        });

        // Migrar datos de state a status
        DB::table('patients')->get()->each(function ($patient) {
            $status = match ($patient->state) {
                'activo' => 'active',
                'inactivo' => 'inactive',
                'dado_de_alta' => 'discharged',
                default => 'active',
            };
            DB::table('patients')->where('id', $patient->id)->update(['status' => $status]);
        });

        // Agregar índices
        Schema::table('patients', function (Blueprint $table) {
            $table->index('patient_code');
            $table->index('status');
            $table->index('admission_date');
        });

        // Eliminar columna state antigua después de migrar
        Schema::table('patients', function (Blueprint $table) {
            $table->dropColumn('state');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->enum('state', ['activo', 'inactivo', 'en_tratamiento', 'dado_de_alta'])->default('activo');

            DB::statement("UPDATE patients SET state = CASE 
				WHEN status = 'active' THEN 'activo'
				WHEN status = 'inactive' THEN 'inactivo'
				WHEN status = 'discharged' THEN 'dado_de_alta'
				ELSE 'activo'
			END");

            $table->dropIndex(['patient_code']);
            $table->dropIndex(['status']);
            $table->dropIndex(['admission_date']);
            $table->string('name')->after('id');
            DB::statement('UPDATE patients SET name = full_name');

            $table->dropColumn([
                'patient_code',
                'full_name',
                'gender',
                'nationality',
                'marital_status',
                'occupation',
                'religion',
                'address',
                'phone',
                'admission_type',
                'admission_date',
                'discharge_date',
                'status',
            ]);
        });
    }
};
