<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ApplicationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
   public function rules(): array {
    return [
        'customer_full_name' => 'nullable|string|max:255',
        'inn' => 'required|string', // ИНН обязателен [cite: 55]
        'product_type' => 'required|in:card,deposit,credit', // [cite: 56]
        'amount' => [
            'nullable', 'numeric',
            // Сумма обязательна и > 0 для депозита/кредита [cite: 29, 58, 88]
            function ($attr, $val, $fail) {
                $type = $this->product_type;
                if (in_array($type, ['deposit', 'credit']) && $val <= 0) $fail('Сумма должна быть > 0.');
                if ($type === 'card' && !empty($val)) $fail('Для карты сумма должна быть пустой.'); // [cite: 30, 89]
            },
        ],
        'employee_comment' => 'nullable|string',
    ];
}
}
