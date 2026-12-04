<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class AuthRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'login.required' => 'заполните все поля',
            'password.required' => 'заполните поле',
        ];
    }

    public function messages(): array
    {
        return [
            'login.required'    => 'Введите логин',
            'password.required' => 'Введите пароль',
        ];
    }
}
