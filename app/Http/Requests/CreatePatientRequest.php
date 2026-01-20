<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreatePatientRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $user = \Illuminate\Support\Facades\Auth::user();

        return $user && $user->isEmployee();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // Datos Administrativos y de Identificación
            'nombre_completo' => ['required', 'string', 'max:255'],
            'edad' => ['required', 'integer', 'min:1', 'max:150'],
            'sexo' => ['required', 'in:femenino,masculino,otro'],
            'nacionalidad' => ['nullable', 'string', 'max:255'],
            'estado_civil' => ['nullable', 'string', 'max:255'],
            'ocupacion' => ['nullable', 'string', 'max:255'],
            'religión' => ['nullable', 'string', 'max:255'],
            'domicilio' => ['required', 'string'],
            'telefono' => ['required', 'string', 'max:20'],

            // Datos del Responsable o Tutor Legal
            'nombre_responsable' => ['required', 'string', 'max:255'],
            'parentesco' => ['required', 'string', 'max:255'],
            'domicilio-responsable' => ['required', 'string'],
            'email_responsable' => ['required', 'email', 'max:255'],
            'telefono_contacto_responsable' => ['required', 'string', 'max:20'],

            // Datos Médicos y de Salud
            'motivo_ingreso' => ['required', 'string'],
            'enfermedades_cronicas' => ['nullable', 'string'],
            'cirugias_previas' => ['nullable', 'string', 'max:255'],
            'alergias' => ['nullable', 'string', 'max:255'],
            'medicamentos_actuales' => ['nullable', 'string'],
            'antecedentes_psiquiatricos' => ['nullable', 'string'],
            'enfermedades_familiares' => ['nullable', 'string'],

            // Tipo de Ingreso - solo puede seleccionar uno
            'tipo_ingreso' => ['required', 'string', 'in:Voluntario,Involuntario'],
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
            'nombre_completo.required' => 'El nombre completo es obligatorio.',
            'edad.required' => 'La edad es obligatoria.',
            'edad.min' => 'La edad debe ser mayor a 0.',
            'edad.max' => 'La edad no puede ser mayor a 150.',
            'sexo.required' => 'El sexo es obligatorio.',
            'domicilio.required' => 'El domicilio es obligatorio.',
            'telefono.required' => 'El teléfono de contacto es obligatorio.',
            'nombre_responsable.required' => 'El nombre del responsable es obligatorio.',
            'parentesco.required' => 'El parentesco es obligatorio.',
            'domicilio-responsable.required' => 'El domicilio del responsable es obligatorio.',
            'email_responsable.required' => 'El correo electrónico del responsable es obligatorio.',
            'email_responsable.email' => 'El correo electrónico debe ser válido.',
            'telefono_contacto_responsable.required' => 'El teléfono del responsable es obligatorio.',
            'motivo_ingreso.required' => 'El motivo principal del ingreso/consulta es obligatorio.',
            'tipo_ingreso.required' => 'El campo tipo de ingreso es requerido.',
            'tipo_ingreso.in' => 'El tipo de ingreso seleccionado no es válido.',
        ];
    }
}
