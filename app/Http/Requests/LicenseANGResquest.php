<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LicenseANGResquest extends FormRequest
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
            'modulo' => 'nullable|string|max:255',
            'licenca' => 'nullable|string|max:255',
            'tempo' => 'nullable|string|max:255',
            'cod_empresa' => 'nullable|integer',
            'nif' => 'required|string|max:255',
            'tipo_licenca' => 'nullable|in:Desktop,Web',
            'situacao' => 'nullable|string|max:50',
            'status' => 'nullable|in:Activo,Bloqueado,Expirado',
            'dispositivos_permitidos' => 'nullable|integer',
            'parceiro' => 'nullable|string|max:255',
            'dispositivo' => 'nullable|string|max:255',
            'SO' => 'nullable|string|max:255',
            'processador' => 'nullable|string|max:255',
            'data_activacao' => 'nullable|date',
            'data_renovacao' => 'nullable|date',
            'data_update' => 'nullable|date',
            'data_criate' => 'nullable|date',
        ];
    }

    /**
     * Get custom messages for validation errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nif.required' => 'O NIF é obrigatório.',
            'nif.string' => 'O NIF deve ser uma string.',
            'nif.max' => 'O NIF não pode ter mais de 255 caracteres.',
            'tipo_licenca.in' => 'O tipo de licença deve ser Desktop ou Web.',
            'status.in' => 'O status deve ser Activo, Bloqueado ou Expirado.',
            'data_activacao.date' => 'A data de ativação deve ser uma data válida.',
            'data_renovacao.date' => 'A data de renovação deve ser uma data válida.',
            'data_update.date' => 'A data de atualização deve ser uma data válida.',
            'data_criate.date' => 'A data de criação deve ser uma data válida.',
        ];
    }

}
