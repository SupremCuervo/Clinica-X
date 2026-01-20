<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('especialistas')) {
            return;
        }

        $especialistas = DB::table('especialistas')->get();

        foreach ($especialistas as $especialista) {
            // Verificar si ya existe un usuario con este email
            $existingUser = DB::table('users')->where('email', $especialista->email)->first();

            $userId = null;

            if ($existingUser) {
                // Si existe, usar ese ID y actualizar el role si es necesario
                $userId = $existingUser->id;
                DB::table('users')
                    ->where('id', $userId)
                    ->update(['role' => 'terapeuta']);
            } else {
                // Crear nuevo usuario en la tabla users
                $userId = DB::table('users')->insertGetId([
                    'name' => $especialista->nombre_completo ?? $especialista->name,
                    'email' => $especialista->email,
                    'email_verified_at' => $especialista->email_verified_at,
                    'password' => $especialista->password,
                    'role' => 'terapeuta',
                    'phone' => $especialista->phone,
                    'profile_photo_path' => $especialista->profile_photo_path,
                    'status' => 'active',
                    'remember_token' => $especialista->remember_token,
                    'created_at' => $especialista->created_at,
                    'updated_at' => $especialista->updated_at,
                ]);
            }

            // Verificar si ya existe un registro de empleado para este usuario
            $existingEmployee = DB::table('employees')->where('user_id', $userId)->first();

            if (! $existingEmployee) {
                // Crear registro en employees con la información profesional
                DB::table('employees')->insert([
                    'user_id' => $userId,
                    'specialty' => $especialista->specialty ?? '',
                    'professional_license' => $especialista->cedula_profesional ?? null,
                    'rfc' => $especialista->rfc ?? null,
                    'curp' => $especialista->curp ?? null,
                    'max_education_level' => $especialista->grado_maximo_estudio ?? null,
                    'graduation_year' => $especialista->ano_titulacion ? (int) $especialista->ano_titulacion : null,
                    'postgraduate_certifications' => $especialista->posgrados_certificaciones ?? null,
                    'years_of_experience' => $especialista->anos_experiencia ? (int) $especialista->anos_experiencia : null,
                    'specific_experience' => $especialista->experiencia_especifica ?? null,
                    'therapeutic_approach' => $especialista->enfoque_terapeutico ?? null,
                    'publications_research' => $especialista->publicaciones_investigaciones ?? null,
                    'consultation_schedule' => $especialista->horario_consulta ?? null,
                    'office_location' => $especialista->ubicacion_consultorio ?? null,
                    'employee_number' => $especialista->numero_empleado ?? null,
                    'created_at' => $especialista->created_at,
                    'updated_at' => $especialista->updated_at,
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Obtener todos los usuarios con role 'terapeuta' que tienen un registro en employees
        $employees = DB::table('employees')
            ->join('users', 'employees.user_id', '=', 'users.id')
            ->where('users.role', 'terapeuta')
            ->select('employees.*', 'users.*')
            ->get();

        // Eliminar los registros de employees
        DB::table('employees')
            ->whereIn('user_id', $employees->pluck('user_id'))
            ->delete();

        // Nota: No eliminamos los usuarios de la tabla users porque pueden tener otros datos relacionados
        // Solo actualizamos el role si es necesario
        // Si necesitas eliminar completamente los usuarios, puedes hacerlo manualmente
    }
};
