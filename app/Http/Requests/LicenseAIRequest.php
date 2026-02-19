<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LicenseAIRequest extends FormRequest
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
            'nif' => 'required|string', // NIF da empresa
            'id_empresa' => 'required', // A empresa usará a licença
            'dias' => 'nullable|integer|min:1',
            'dias_custom' => 'nullable|integer|min:1', // Tempo de licença personalizado
            'with_whatsapp' => 'sometimes', // Acesso ao WhatsApp
            'tipo_licenca' => 'required|in:web,desktop,mobile', // Tipo de licença
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator)
        {
            $dias = $this->input('dias');
            $diasCustom = $this->input('dias_custom');

            // Nenhum dos dois preenchido
            if (empty($dias) && empty($diasCustom))
            {
                $validator->errors()->add('dias', 'Você deve preencher o campo "dias" ou "dias personalizados".');
            }

            // Ambos preenchidos
            if (!empty($dias) && !empty($diasCustom))
            {
                $validator->errors()->add('dias_custom', 'Preencha apenas um dos campos: "dias" ou "dias personalizados", não ambos.');
            }
        });
    }

    public function messages()
    {
        return [
            'id_empresa.required' => 'O campo Empresa é obrigatório.',
            'dias.integer' => 'O tempo de licença deve ser um número inteiro.',
            'dias_custom.integer' => 'O tempo de licença personalizado deve ser um número inteiro.',
            'dias_custom.min' => 'O tempo de licença personalizado deve ser pelo menos 1 dia.',
            'nif.required' => 'O campo NIF é obrigatório.',
            'nif.string' => 'O NIF deve ser uma string.',
            'with_whatsapp.beetween' => 'O campo de acesso ao WhatsApp deve ser marcado ou desmarcado.',
            'tipo_licenca.required' => 'O campo Tipo de Licença é obrigatório.',
            'tipo_licenca.in' => 'O campo Tipo de Licença deve ser um dos seguintes valores: web, desktop, mobile.',
        ];
    }
}
