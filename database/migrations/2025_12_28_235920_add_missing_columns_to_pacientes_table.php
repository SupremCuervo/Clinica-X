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
        Schema::table('pacientes', function (Blueprint $table) {
            // Agregar full_name si no existe
            if (! Schema::hasColumn('pacientes', 'full_name')) {
                $table->string('full_name')->nullable()->after('patient_code');
            }

            // Agregar gender si no existe
            if (! Schema::hasColumn('pacientes', 'gender')) {
                $table->enum('gender', ['male', 'female', 'other'])->nullable()->after('age');
            }

            // Agregar nationality si no existe
            if (! Schema::hasColumn('pacientes', 'nationality')) {
                $table->string('nationality')->nullable()->after('gender');
            }

            // Agregar marital_status si no existe
            if (! Schema::hasColumn('pacientes', 'marital_status')) {
                $table->string('marital_status')->nullable()->after('nationality');
            }

            // Agregar occupation si no existe
            if (! Schema::hasColumn('pacientes', 'occupation')) {
                $table->string('occupation')->nullable()->after('marital_status');
            }

            // Agregar religion si no existe
            if (! Schema::hasColumn('pacientes', 'religion')) {
                $table->string('religion')->nullable()->after('occupation');
            }

            // Agregar address si no existe
            if (! Schema::hasColumn('pacientes', 'address')) {
                $table->text('address')->nullable()->after('religion');
            }

            // Agregar phone si no existe
            if (! Schema::hasColumn('pacientes', 'phone')) {
                $table->string('phone')->nullable()->after('address');
            }

            // Agregar admission_type si no existe
            if (! Schema::hasColumn('pacientes', 'admission_type')) {
                $table->string('admission_type')->nullable()->after('phone');
            }

            // Agregar admission_date si no existe
            if (! Schema::hasColumn('pacientes', 'admission_date')) {
                $table->date('admission_date')->nullable()->after('admission_type');
            }

            // Agregar discharge_date si no existe
            if (! Schema::hasColumn('pacientes', 'discharge_date')) {
                $table->date('discharge_date')->nullable()->after('admission_date');
            }

            // Agregar status si no existe
            if (! Schema::hasColumn('pacientes', 'status')) {
                $table->enum('status', ['active', 'inactive', 'discharged'])->default('active')->after('discharge_date');
            }

            // Agregar especialista_id si no existe
            if (! Schema::hasColumn('pacientes', 'especialista_id')) {
                $table->foreignId('especialista_id')->nullable()->after('status')->constrained('especialistas')->onDelete('set null');
            }
        });

        // Copiar datos de name a full_name si existe name y full_name está vacío
        if (Schema::hasColumn('pacientes', 'name')) {
            DB::statement('UPDATE pacientes SET full_name = name WHERE (full_name IS NULL OR full_name = "")');
        }

        // Hacer full_name NOT NULL después de copiar datos
        if (Schema::hasColumn('pacientes', 'full_name')) {
            Schema::table('pacientes', function (Blueprint $table) {
                $table->string('full_name')->nullable(false)->change();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pacientes', function (Blueprint $table) {
            $columnsToDrop = [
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
                'especialista_id',
            ];

            foreach ($columnsToDrop as $column) {
                if (Schema::hasColumn('pacientes', $column)) {
                    // Eliminar foreign key si existe
                    if ($column === 'especialista_id') {
                        try {
                            $table->dropForeign(['especialista_id']);
                        } catch (\Exception $e) {
                            // Ignorar si no existe
                        }
                    }
                    $table->dropColumn($column);
                }
            }
        });
    }
};
