<?php

namespace App\Http\Requests\Authentication;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class LoginRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'identity_document' => 'required|numeric|digits_between:7,8|exists:users',
            'password' => 'required|string',
        ];
    }

    public function messages(): array
    {
        return [
            'identity_document' => [
                'required' => 'La Cedula Es Obligatoria',
                'numeric' => 'La Cédula Ingresada No Debe Contener Letras o Simbolos.',
                'digits_between' => 'Ingrese una Cédula de longitud entre 7 u 8 Dígitos.',
                'exists' => 'Credenciales Invalidas.'
            ],
            'password' => [
                'La Contraseña es Obligatoria',
                'string' => 'La Contraseña Ingresada Posee un Formato Incorrecto.',
            ]
        ];
    }
}
