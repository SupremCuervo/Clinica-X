<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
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

        $rules = [
            'name' => ['required', 'string', 'max:255'],
        ];

        if ($this->has('email')) {
            $rules['email'] = [
                'required',
                'email',
                'max:255',
                $userId ? Rule::unique('users')->ignore($userId) : Rule::unique('users'),
            ];
        }

        if ($this->has('phone')) {
            $rules['phone'] = ['nullable', 'string', 'max:255'];
        }

        return $rules;
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'El nombre es obligatorio.',
            'name.max' => 'El nombre no puede exceder 255 caracteres.',
        ];
    }
}
