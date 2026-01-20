<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEspecialistaProfesionalRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdministrator();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['nullable', 'string', 'max:255'],
            'nombre_completo' => ['nullable', 'string', 'max:255'], // Mantener por compatibilidad
            'specialty' => ['nullable', 'string', 'max:255'],
            'cedula_profesional' => ['nullable', 'string', 'max:255'],
            'rfc' => ['nullable', 'string', 'max:255'],
            'curp' => ['nullable', 'string', 'max:255'],
            'grado_maximo_estudio' => ['nullable', 'string', 'max:255'],
            'ano_titulacion' => ['nullable', 'string', 'max:255'],
            'posgrados_certificaciones' => ['nullable', 'string'],
            'anos_experiencia' => ['nullable', 'string', 'max:255'],
            'experiencia_especifica' => ['nullable', 'string'],
            'enfoque_terapeutico' => ['nullable', 'string'],
            'publicaciones_investigaciones' => ['nullable', 'string'],
            'horario_consulta' => ['nullable', 'string'],
            'ubicacion_consultorio' => ['nullable', 'string', 'max:255'],
            'numero_empleado' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nombre_completo.max' => 'El nombre completo no puede exceder 255 caracteres.',
            'specialty.max' => 'La especialidad no puede exceder 255 caracteres.',
            'cedula_profesional.max' => 'La cédula profesional no puede exceder 255 caracteres.',
            'rfc.max' => 'El RFC no puede exceder 255 caracteres.',
            'curp.max' => 'El CURP no puede exceder 255 caracteres.',
            'grado_maximo_estudio.max' => 'El grado máximo de estudio no puede exceder 255 caracteres.',
            'ano_titulacion.max' => 'El año de titulación no puede exceder 255 caracteres.',
            'ubicacion_consultorio.max' => 'La ubicación del consultorio no puede exceder 255 caracteres.',
            'numero_empleado.max' => 'El número de empleado no puede exceder 255 caracteres.',
        ];
    }
}
