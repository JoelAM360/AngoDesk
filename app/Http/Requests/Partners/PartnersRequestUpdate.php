<?php

namespace App\Http\Requests\Partners;

use Illuminate\Foundation\Http\FormRequest;

class PartnersRequestUpdate extends FormRequest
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
        $partner = $this->route('partner');

        return [
            'company_name' => 'required|string|max:255',
            'responsible_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $partner->user->id,
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'nif' => 'required|string|max:50',
            'level' => 'required|in:1,2',
            'registration_date' => 'nullable|date',
            'city_id' => 'required|exists:cities,id',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'birth_date' => 'nullable|date',
            'nationality' => 'required|string|max:100',
            'neighborhood' => 'nullable|string|max:100',
            'house_number' => 'nullable|string|max:20',
            'province' => 'required|string|max:100',
            'gender' => 'required|in:M,F,O',
            'password' => 'nullable|string|min:8|confirmed',
            'active' => 'required',
            'contract_start_date' => 'required|date',
            'contract_end_date' => 'required|date|after_or_equal:contract_start_date',
            'seller_id' => 'required|exists:sellers,id',
            'phone_company' => 'required|string|max:20',
            'contract_details' => 'required|string',
            'types_of_service' => 'required|string',
            'proveniencia_id' => 'required|exists:proveniencia,id',
            'price' => 'required'
        ];
    }

    public function messages(): array
    {
        return [
            'company_name.required' => 'O nome da empresa é obrigatório.',
            'company_name.max' => 'O nome da empresa não pode exceder 255 caracteres.',
            'responsible_name.required' => 'O nome do responsável é obrigatório.',
            'responsible_name.max' => 'O nome do responsável não pode exceder 255 caracteres.',
            'email.required' => 'O e-mail é obrigatório.',
            'email.email' => 'Por favor, insira um endereço de e-mail válido.',
            'email.unique' => 'Este e-mail já está em uso.',
            'email.max' => 'O e-mail não pode exceder 255 caracteres.',
            'phone.required' => 'O telefone é obrigatório.',
            'phone.max' => 'O telefone não pode ter mais de 20 caracteres.',
            'address.required' => 'O endereço é obrigatório.',
            'address.max' => 'O endereço não pode exceder 255 caracteres.',
            'nif.required' => 'O NIF é obrigatório.',
            'nif.max' => 'O NIF não pode exceder 50 caracteres.',
            'level.required' => 'O nível do parceiro é obrigatório.',
            'level.in' => 'O nível do parceiro deve ser 1 ou 2.',
            'city_id.required' => 'A cidade é obrigatória.',
            'city_id.exists' => 'A cidade selecionada é inválida.',
            'logo.image' => 'O arquivo deve ser uma imagem.',
            'logo.mimes' => 'A imagem deve ser dos tipos: jpeg, png, jpg ou gif.',
            'logo.max' => 'A imagem não pode ter mais de 2MB.',
            'nationality.required' => 'A nacionalidade é obrigatória.',
            'nationality.max' => 'A nacionalidade não pode exceder 100 caracteres.',
            'province.required' => 'A província é obrigatória.',
            'province.max' => 'A província não pode exceder 100 caracteres.',
            'gender.required' => 'O gênero é obrigatório.',
            'gender.in' => 'O gênero deve ser M, F ou O.',
            'password.min' => 'A senha deve ter pelo menos 8 caracteres.',
            'password.confirmed' => 'A confirmação da senha não corresponde.',
            'active.required' => 'O status ativo é obrigatório.',
            'contract_start_date.required' => 'A data de início do contrato é obrigatória.',
            'contract_start_date.date' => 'A data de início do contrato deve ser uma data válida.',
            'contract_end_date.required' => 'A data de término do contrato é obrigatória.',
            'contract_end_date.date' => 'A data de término do contrato deve ser uma data válida.',
            'contract_end_date.after_or_equal' => 'A data de término do contrato deve ser posterior ou igual à data de início.',
            'seller_id.required' => 'O vendedor é obrigatório.',
            'seller_id.exists' => 'O vendedor selecionado é inválido.',
            'phone_company.required' => 'O telefone da empresa é obrigatório.',
            'phone_company.max' => 'O telefone da empresa não pode ter mais de 20 caracteres.',
            'contract_details.required' => 'Os detalhes do contrato são obrigatórios.',
            'types_of_service.required' => 'Os tipos de serviço são obrigatórios.',
            'proveniencia_id.required' => 'A proveniência é obrigatória.',
            'proveniencia_id.exists' => 'A proveniência selecionada é inválida.',
            'price.required' => 'O preço é obrigatório.',
        ];
    }
}
