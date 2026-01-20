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
        if (! Schema::hasTable('users')) {
            return;
        }

        // Migrar visitantes
        $visitantes = DB::table('users')->where('role', 'visitante')->get();
        foreach ($visitantes as $user) {
            DB::table('visitantes')->insert([
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'email_verified_at' => $user->email_verified_at,
                'password' => $user->password,
                'phone' => $user->phone ?? null,
                'phone_verified_at' => $user->phone_verified_at ?? null,
                'profile_photo_path' => $user->profile_photo_path ?? null,
                'remember_token' => $user->remember_token,
                'created_at' => $user->created_at,
                'updated_at' => $user->updated_at,
            ]);
        }

        // Migrar especialistas
        $especialistas = DB::table('users')->where('role', 'terapeuta')->get();
        foreach ($especialistas as $user) {
            DB::table('especialistas')->insert([
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'email_verified_at' => $user->email_verified_at,
                'password' => $user->password,
                'phone' => $user->phone ?? null,
                'profile_photo_path' => $user->profile_photo_path ?? null,
                'specialty' => 'Terapia General', // Valor por defecto si no hay especialidad
                'remember_token' => $user->remember_token,
                'created_at' => $user->created_at,
                'updated_at' => $user->updated_at,
            ]);
        }

        // Migrar administradores
        $administradores = DB::table('users')->where('role', 'administrador')->get();
        foreach ($administradores as $user) {
            DB::table('administradores')->insert([
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'email_verified_at' => $user->email_verified_at,
                'password' => $user->password,
                'phone' => $user->phone ?? null,
                'profile_photo_path' => $user->profile_photo_path ?? null,
                'remember_token' => $user->remember_token,
                'created_at' => $user->created_at,
                'updated_at' => $user->updated_at,
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No se puede revertir fácilmente, se perderían datos
    }
};
