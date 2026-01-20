<?php

namespace Database\Seeders;

use App\Models\ClinicSetting;
use Illuminate\Database\Seeder;

class ClinicSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $defaultSettings = [
            ['clinic_name', 'Clinica X', 'text'],
            ['clinic_logo', null, 'image'],
            ['clinic_description', 'Sistema de gestión de clínica de salud mental', 'description'],
            ['color_status_bar', '#3E5C76', 'color'],
            ['color_principal_actions', '#89b4f8', 'color'],
            ['color_sub_menu', '#A8C5D4', 'color'],
            ['login_logo', null, 'image'],
            ['login_name', 'Clinica', 'text'],
            ['login_description', 'Página donde se inicia sesión para acceder a la página web de la clinica', 'description'],
            ['register_logo', null, 'image'],
            ['register_name', 'Clinica', 'text'],
            ['register_description', 'Página donde se registra el usuario para acceder a la página web de la clinica', 'description'],
        ];

        foreach ($defaultSettings as [$key, $value, $type]) {
            ClinicSetting::set($key, $value, $type);
        }
    }
}
