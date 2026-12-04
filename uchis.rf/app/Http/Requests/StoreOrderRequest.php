<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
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
            'course_id' => ['required', 'exists:courses,id'],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'payment_method' => ['required', 'in:card,cash,invoice'],
        ];
    }

    public function messages(): array
    {
        return [
            'course_id.required' => 'Выберите курс',
            'course_id.exists' => 'Выбранный курс не найден',
            'start_date.required' => 'Укажите дату начала обучения',
            'start_date.date' => 'Некорректный формат даты',
            'start_date.after_or_equal' => 'Дата начала должна быть не раньше сегодня',
            'payment_method.required' => 'Выберите способ оплаты',
            'payment_method.in' => 'Недопустимый способ оплаты',
        ];
    }
}
