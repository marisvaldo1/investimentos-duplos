<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InvestimentoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Autorização controlada pelo middleware
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');
        $required = $isUpdate ? 'sometimes|required' : 'required';

        return [
            'ativo' => $required . '|string|max:255',
            'tipo' => $required . '|in:CALL,PUT',
            'cotacao_atual' => $required . '|numeric|min:0',
            'abertura' => $required . '|numeric|min:0',
            'tae' => $required . '|numeric',
            'strike' => $required . '|numeric|min:0',
            'distancia' => $required . '|numeric',
            'prazo' => $required . '|integer|min:0',
            'cripto' => $required . '|numeric',
            'premio_cripto' => $required . '|numeric',
            'premio_usd' => $required . '|numeric',
            'resultado_percentual' => $required . '|numeric',
            'data_exercicio' => $required . '|date',
            'dias_exercicio' => $required . '|integer|min:0',
            'exercido' => 'sometimes|boolean',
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
            'required' => 'O campo :attribute é obrigatório.',
            'string' => 'O campo :attribute deve ser uma string.',
            'max' => 'O campo :attribute não pode ter mais que :max caracteres.',
            'in' => 'O campo :attribute deve ser CALL ou PUT.',
            'numeric' => 'O campo :attribute deve ser um número.',
            'min' => 'O campo :attribute deve ser no mínimo :min.',
            'integer' => 'O campo :attribute deve ser um número inteiro.',
            'date' => 'O campo :attribute deve ser uma data válida.',
            'boolean' => 'O campo :attribute deve ser verdadeiro ou falso.',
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
            'ativo' => 'ativo',
            'tipo' => 'tipo',
            'cotacao_atual' => 'cotação atual',
            'abertura' => 'abertura',
            'tae' => 'TAE',
            'strike' => 'strike',
            'distancia' => 'distância',
            'prazo' => 'prazo',
            'cripto' => 'cripto',
            'premio_cripto' => 'prêmio em cripto',
            'premio_usd' => 'prêmio em USD',
            'resultado_percentual' => 'resultado percentual',
            'data_exercicio' => 'data de exercício',
            'dias_exercicio' => 'dias para exercício',
            'exercido' => 'exercido',
        ];
    }
}
