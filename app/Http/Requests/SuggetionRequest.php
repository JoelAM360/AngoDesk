<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SuggetionRequest extends FormRequest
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
            'partner_id' => 'required|exists:partners,id',

            'partner_name' => 'required|array',
            'partner_name.*' => 'required|string|max:255',

            'telefone' => 'required|array',
            'telefone.*' => 'required|string|max:20',

            'company_name' => 'required|array',
            'company_name.*' => 'required|string|max:255',

            'email' => 'nullable|array',
            'email.*' => 'nullable|email|max:255',

            'atividade' => 'nullable|array',
            'atividade.*' => 'nullable|string|max:255',

            'city' => 'required|array',
            'city.*' => 'required|string|max:100',

            'provincia' => 'required|array',
            'provincia.*' => 'required|string|max:100',

            'obs' => 'nullable|string|max:1000',
        ];
    }

    public function messages():array 
    {
        return [
        'partner_id.required' => 'O parceiro que está a sugerir deve estar identificado.',
        'partner_id.exists' => 'O parceiro não foi encontrado.',

        'partner_name.required' => 'O campo Nome do Parceiro é obrigatório.',
        'partner_name.*.required' => 'O nome de cada parceiro sugerido é obrigatório.',
        'partner_name.*.max' => 'O nome do parceiro não pode ter mais de 255 caracteres.',

        'telefone.required' => 'O campo Telefone é obrigatório.',
        'telefone.*.required' => 'O telefone de cada parceiro é obrigatório.',
        'telefone.*.max' => 'O telefone não pode ter mais de 20 caracteres.',

        'company_name.required' => 'O campo Nome da Empresa é obrigatório.',
        'company_name.*.required' => 'O nome da empresa de cada parceiro é obrigatório.',
        'company_name.*.max' => 'O nome da empresa não pode ter mais de 255 caracteres.',

        'email.*.email' => 'O email deve ser válido.',
        'email.*.max' => 'O email não pode ter mais de 255 caracteres.',

        'atividade.*.max' => 'A atividade não pode ter mais de 255 caracteres.',

        'city.required' => 'O campo Cidade é obrigatório.',
        'city.*.required' => 'A cidade de cada parceiro é obrigatória.',
        'city.*.max' => 'A cidade não pode ter mais de 100 caracteres.',

        'provincia.required' => 'O campo Província é obrigatório.',
        'provincia.*.required' => 'A província de cada parceiro é obrigatória.',
        'provincia.*.max' => 'A província não pode ter mais de 100 caracteres.',

        'obs.max' => 'A observação não pode ter mais de 1000 caracteres.',
        ];
    }
}
