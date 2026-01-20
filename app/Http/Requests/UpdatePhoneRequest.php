<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UpdatePhoneRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $user = Auth::user();
        $userId = $user ? $user->id : null;

        return [
            'phone' => [
                'required',
                'string',
                'regex:/^\d{10}$/',
                $userId ? Rule::unique('users')->ignore($userId) : Rule::unique('users'),
            ],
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
            'phone.required' => 'El número telefónico es obligatorio.',
            'phone.regex' => 'El número telefónico debe tener exactamente 10 dígitos.',
            'phone.unique' => 'Este número telefónico ya está en uso.',
        ];
    }
}
