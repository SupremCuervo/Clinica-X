<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateEspecialistaProfesionalRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class EspecialistaController extends Controller
{
    /**
     * Update the professional profile of an especialista
     */
    public function updateProfesional(UpdateEspecialistaProfesionalRequest $request, User $especialista): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();

        // Actualizar información básica del usuario si viene en el request
        if (isset($validated['name']) || isset($validated['nombre_completo'])) {
            $name = $validated['name'] ?? $validated['nombre_completo'] ?? null;
            if ($name) {
                $especialista->update(['name' => $name]);
            }
        }

        // Actualizar o crear el registro de empleado
        $employee = $especialista->employee;
        if (! $employee) {
            $employee = $especialista->employee()->create(['specialty' => '']);
        }

        // Mapear campos antiguos a nuevos
        $employeeData = [
            'specialty' => $validated['specialty'] ?? $employee->specialty ?? '',
            'professional_license' => $validated['cedula_profesional'] ?? null,
            'rfc' => $validated['rfc'] ?? null,
            'curp' => $validated['curp'] ?? null,
            'max_education_level' => $validated['grado_maximo_estudio'] ?? null,
            'graduation_year' => isset($validated['ano_titulacion']) ? (int) $validated['ano_titulacion'] : null,
            'postgraduate_certifications' => $validated['posgrados_certificaciones'] ?? null,
            'years_of_experience' => isset($validated['anos_experiencia']) ? (int) $validated['anos_experiencia'] : null,
            'specific_experience' => $validated['experiencia_especifica'] ?? null,
            'therapeutic_approach' => $validated['enfoque_terapeutico'] ?? null,
            'publications_research' => $validated['publicaciones_investigaciones'] ?? null,
            'consultation_schedule' => $validated['horario_consulta'] ?? null,
            'office_location' => $validated['ubicacion_consultorio'] ?? null,
            'employee_number' => $validated['numero_empleado'] ?? null,
        ];

        $employee->update($employeeData);

        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json([
                'message' => 'Perfil profesional actualizado correctamente.',
            ]);
        }

        return back()->with('status', 'Perfil profesional actualizado correctamente.');
    }
}
