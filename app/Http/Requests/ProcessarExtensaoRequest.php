<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProcessarExtensaoRequest extends FormRequest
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
            'dias' => 'nullable|integer|min:1',
            'dias_custom' => 'nullable|integer|min:1',
            'dispositivos_permitidos' => 'nullable',
        ];
    }

    public function messages()
    {
        return [
            'dias.integer' => 'O campo dias deve ser um número inteiro.',
            'dias.min' => 'O valor mínimo para o campo dias é 1.',

            'dias_custom.integer' => 'O campo dias personalizados deve ser um número inteiro.',
            'dias_custom.min' => 'O valor mínimo para o campo dias personalizados é 1.',
        ];
    }

}
