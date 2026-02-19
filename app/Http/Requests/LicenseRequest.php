<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LicenseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    //Get the validation rules that apply to the request.
    public function rules()
    {
        $rules = [
            'dias' => 'nullable|numeric|min:1',
            'dias_custom' => 'nullable|numeric|min:1',
            'modulo' => 'required|string',
            'tipo_licenca' => 'required|in:Desktop,Web,Mobile',
            'dispositivos_permitidos' => 'required',
            'situacao' => 'required|string',
            'empresa_id' => 'nullable|string',
            'precoBase' => 'nullable'
        ];

        if (is_null($this->input('empresa_id')))
        {
            $rules = array_merge($rules, [
                'nome' => 'required|string|min:2',
                'nif' => 'required|min:5||max:25|unique:companies,nif',
                'nome_proprietario' => 'required|string|min:2',
                'numero_proprietario' => 'required|string|min:5',
                'registo_civil' => 'nullable|string',
                'cod_fatura' => 'required|string',
                'razao_social' => 'required|string',
                'tipo_de_negocio' => 'required|string',
                'contacto' => 'required|string',
                'tel_dois' => 'nullable|string',
                'email' => 'required|email',
                'site' => 'nullable|url',
                'pais' => 'required|string',
                'cidade' => 'required|string',
                'endereco' => 'required|string',
                'regime' => 'required|string',
                'password' => 'required|string|min:4',
            ]);
        }

        return $rules;
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator)
        {
            if (!$this->filled('dias') && !$this->filled('dias_custom'))
            {
                $validator->errors()->add('dias', 'Preencha pelo menos dias ou número personalizado de dias.');
            }

            if ($this->filled('dias') && $this->filled('dias_custom'))
            {
                $validator->errors()->add('dias', 'Preencha apenas um entre dias ou número personalizado de dias, não ambos.');
            }
        });
    }

    //Get custom messages for validation errors.
    public function messages()
    {
        return [
            // Campos comuns
            'dias.numeric' => 'O campo dias deve ser um número.',
            'dias.min' => 'O campo dias deve ter no mínimo 1.',
            'dias_custom.numeric' => 'O campo dias personalizados deve ser um número.',
            'dias_custom.min' => 'O campo dias personalizados deve ter no mínimo 1.',
            'modulo.required' => 'O campo módulo é obrigatório.',
            'tipo_licenca.required' => 'O tipo de licença é obrigatório.',
            'tipo_licenca.in' => 'O tipo de licença deve ser Desktop, Web ou Mobile.',
            'dispositivos_permitidos.required' => 'O campo de dispositivos permitidos é obrigatório.',
            'situacao.required' => 'A situação é obrigatória.',

            // Campos obrigatórios só quando empresa_id for null
            'nome.required' => 'O nome da empresa é obrigatório.',
            'nome.string' => 'O nome da empresa deve ser um texto.',
            'nome.min' => 'O nome da empresa deve ter no mínimo 2 caracteres.',
            'nif.required' => 'O NIF é obrigatório.',
            'nome_proprietario.required' => 'O nome do proprietário é obrigatório.',
            'nome_proprietario.string' => 'O nome do proprietário deve ser um texto.',
            'nome_proprietario.min' => 'O nome do proprietário deve ter no mínimo 2 caracteres.',
            'numero_proprietario.required' => 'O número do proprietário é obrigatório.',
            'numero_proprietario.string' => 'O número do proprietário deve ser um texto.',
            'numero_proprietario.min' => 'O número do proprietário deve ter no mínimo 5 caracteres.',
            'registo_civil.string' => 'O registo civil deve ser um texto.',
            'cod_fatura.required' => 'O código da fatura é obrigatório.',
            'cod_fatura.string' => 'O código da fatura deve ser um texto.',
            'razao_social.required' => 'A razão social é obrigatória.',
            'razao_social.string' => 'A razão social deve ser um texto.',
            'tipo_de_negocio.required' => 'O tipo de negócio é obrigatório.',
            'tipo_de_negocio.string' => 'O tipo de negócio deve ser um texto.',
            'contacto.required' => 'O contacto é obrigatório.',
            'contacto.string' => 'O contacto deve ser um texto.',
            'tel_dois.string' => 'O segundo telefone deve ser um texto.',
            'email.required' => 'O email é obrigatório.',
            'email.email' => 'O email informado não é válido.',
            'site.url' => 'O site informado não é uma URL válida.',
            'pais.required' => 'O país é obrigatório.',
            'pais.string' => 'O país deve ser um texto.',
            'cidade.required' => 'A cidade é obrigatória.',
            'cidade.string' => 'A cidade deve ser um texto.',
            'endereco.required' => 'O endereço é obrigatório.',
            'endereco.string' => 'O endereço deve ser um texto.',
            'regime.required' => 'O regime é obrigatório.',
            'regime.string' => 'O regime deve ser um texto.',
            'password.required' => 'A senha é obrigatória.',
            'password.string' => 'A senha deve ser um texto.',
            'password.min' => 'A senha deve ter no mínimo 4 caracteres.',
        ];
    }

}
