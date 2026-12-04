<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class RgisterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function register()
    {
        return $this->validate($requset->all(), [
            'login' => 'required|min:6|regex:/^[a-zA-Z0-9]+$/|unique:users,login',
            'password' => 'required|min:8|confirmed',
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|unique:users,email',
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'required' => 'данное поле не должно быть пустым',
            'login.min' => 'Логин должен содержать минимум 6 символов',
            'login.regex' => 'Логин может содержать только латинские буквы и цифры',
            'login.unique' => 'Такой логин уже существует',
            'password.min' => 'Пароль должен содержать минимум 8 символов',
            'password.confirmed' => 'Пароли не совпадают',
            'fio.required' => 'ФИО обязательно',
            'phone.required' => 'Телефон обязателен',
            'email.required' => 'Email обязателен',
            'email.email' => 'Некорректный email',
            'email.unique' => 'Такой email уже зарегистрирован',
        ];
    }

    public function messages(): array
    {
        return [
            'login.required' => 'Логин обязателен',
            'login.min' => 'Логин должен содержать минимум 6 символов',
            'login.regex' => 'Логин может содержать только латинские буквы и цифры',
            'login.unique' => 'Такой логин уже существует',
            'password.required' => 'Пароль обязателен',
            'password.min' => 'Пароль должен содержать минимум 8 символов',
            'password.confirmed' => 'Пароли не совпадают',
            'fio.required' => 'ФИО обязательно',
            'phone.required' => 'Телефон обязателен',
            'email.required' => 'Email обязателен',
            'email.email' => 'Некорректный email',
            'email.unique' => 'Такой email уже зарегистрирован',
        ];
    }
}
