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
            'sort_order' => 'nullable|in:ask,desk',
            'sort_date' => 'nullable|in:ask,desk',
            'sort_amount' => 'nullable|in:ask,desk',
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
            'sort_order' => $this->sort_order ?? 'активен',
            'sort_date' => $this->sort_date ?? 'активен',
            'sort_amount' => $this->sort_amount ?? 'активен',
        ]);
    }

    protected function passedValidation(): void
    {
        request()->merge($this->toArray());
    }
}
