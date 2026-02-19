<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PartnerBalanceRechargeRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'amount' => 'required|numeric|min:0.01|max:999999.99',
            'payment_method' => 'nullable|string|max:100',
            'reference' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:500',
            'type' => "nullable|in:add,subtract,update"
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'amount.required' => 'O valor da recarga é obrigatório.',
            'amount.numeric' => 'O valor deve ser um número válido.',
            'amount.min' => 'O valor mínimo para recarga é AOA 0,01.',
            'amount.max' => 'O valor máximo para recarga é AOA 999.999,99.',
            'payment_method.max' => 'O método de pagamento não pode ter mais de 100 caracteres.',
            'reference.max' => 'A referência não pode ter mais de 100 caracteres.',
            'description.max' => 'A descrição não pode ter mais de 500 caracteres.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array
     */
    public function attributes(): array
    {
        return [
            'amount' => 'valor',
            'payment_method' => 'método de pagamento',
            'reference' => 'referência',
            'description' => 'descrição',
        ];
    }
} 