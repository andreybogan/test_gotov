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
            'pagination' => 'nullable|integer|between:3,10',
        ];
    }
}
