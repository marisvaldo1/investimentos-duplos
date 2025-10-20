<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PermissaoRequest extends FormRequest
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
            'nome' => 'required|string|max:100',
            'tabela' => 'required|string|max:100',
            'acao' => 'required|in:criar,editar,excluir,visualizar',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nome.required' => 'O nome da permissão é obrigatório.',
            'nome.max' => 'O nome não pode ter mais de 100 caracteres.',
            'tabela.required' => 'A tabela é obrigatória.',
            'tabela.max' => 'A tabela não pode ter mais de 100 caracteres.',
            'acao.required' => 'A ação é obrigatória.',
            'acao.in' => 'A ação deve ser: criar, editar, excluir ou visualizar.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'nome' => 'nome da permissão',
            'tabela' => 'tabela',
            'acao' => 'ação',
        ];
    }

    /**
     * Validates that the combination of tabela + acao is unique
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $exists = \App\Models\Permissao::where('tabela', $this->tabela)
                ->where('acao', $this->acao)
                ->exists();

            if ($exists) {
                $validator->errors()->add('tabela', 'Já existe uma permissão com esta tabela e ação.');
            }
        });
    }
}
