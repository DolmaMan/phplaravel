<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($this->route('user'))],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(['user', 'student'])],
        ];
    }

    public function attributes(): array
    {
        return ['name' => 'имя', 'email' => 'email', 'password' => 'пароль', 'role' => 'роль'];
    }

    public function messages(): array
    {
        return [
            'required' => 'Поле «:attribute» обязательно.',
            'string' => 'Поле «:attribute» должно быть строкой.',
            'max' => 'Поле «:attribute» должно содержать не более :max символов.',
            'min' => 'Поле «:attribute» должно содержать не менее :min символов.',
            'email' => 'Укажите корректный email.',
            'unique' => 'Этот email уже используется.',
            'confirmed' => 'Подтверждение пароля не совпадает.',
            'in' => 'Выберите допустимое значение поля «:attribute».',
        ];
    }
}
