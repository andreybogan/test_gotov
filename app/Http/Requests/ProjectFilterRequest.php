<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProjectFilterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Получаем правила валидации, которые применяются к запросу.
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'sort_order' => 'nullable|in:asc,desc',
            'sort_date' => 'nullable|in:asc,desc',
            'sort_amount' => 'nullable|in:asc,desc',
            'start_date' => 'nullable|date-format:Y-m-d',
            'status' => 'nullable|in:активен,закрыт',
            'per_page' => 'nullable|integer|between:3,10',
        ];
    }

    /**
     * Подготавливаем данные из запроса перед применением правил валидации.
     * @return void
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'per_page' => $this->per_page ?? 3,
            'status' => $this->status ?? 'активен',
        ]);
    }

    /**
     * Подготавливаем данные из запроса после применением правил валидации.
     * @return void
     */
    protected function passedValidation(): void
    {
        // Мержим полученные результаты с исходным request, чтобы иметь к ним доступ из кода.
        // Возможно это костыль, но так как было некогда продумывать архитектуру внедрения
        // провалидированных данных в Pipeline, решил остановиться на этой возможности.
        request()->merge($this->toArray());
    }
}
