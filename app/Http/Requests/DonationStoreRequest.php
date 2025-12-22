<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;

class DonationStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Подготавливаем данные из запроса перед применением правил валидации.
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'project_id' => 'required|integer|exists:projects,id',
            'donate_at' => 'required|date-format:Y-m-d H:i:s|before_or_equal:' . Carbon::now()->toDateTimeString(),
            'amount' => 'required|integer',
            'comment' => 'nullable|string|max:1000',
        ];
    }

    /**
     * Подготавливаем данные из запроса перед применением правил валидации.
     * @return void
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'donate_at' => $this->donate_at ?? Carbon::now()->toDateTimeString(),
        ]);
    }
}
