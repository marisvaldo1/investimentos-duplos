<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MoedaRequest extends FormRequest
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
        $moedaId = $this->route('id');
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');

        return [
            'simbolo' => [
                $isUpdate ? 'sometimes' : 'required',
                'string',
                'max:10',
                'uppercase',
                Rule::unique('moedas_cotacao', 'simbolo')->ignore($moedaId),
            ],
            'nome' => ($isUpdate ? 'sometimes|' : '') . 'required|string|max:100',
            'preco_atual' => 'nullable|numeric|min:0',
            'variacao_24h' => 'nullable|numeric',
            'volume_24h' => 'nullable|numeric|min:0',
            'market_cap' => 'nullable|numeric|min:0',
            'ativo' => 'sometimes|boolean',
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
            'simbolo.required' => 'O símbolo da moeda é obrigatório.',
            'simbolo.unique' => 'Já existe uma moeda com este símbolo.',
            'simbolo.max' => 'O símbolo não pode ter mais de 10 caracteres.',
            'simbolo.uppercase' => 'O símbolo deve estar em maiúsculas.',
            'nome.required' => 'O nome da moeda é obrigatório.',
            'nome.max' => 'O nome não pode ter mais de 100 caracteres.',
            'preco_atual.numeric' => 'O preço deve ser um número.',
            'preco_atual.min' => 'O preço deve ser maior ou igual a zero.',
            'variacao_24h.numeric' => 'A variação deve ser um número.',
            'volume_24h.numeric' => 'O volume deve ser um número.',
            'volume_24h.min' => 'O volume deve ser maior ou igual a zero.',
            'market_cap.numeric' => 'O market cap deve ser um número.',
            'market_cap.min' => 'O market cap deve ser maior ou igual a zero.',
            'ativo.boolean' => 'O campo ativo deve ser verdadeiro ou falso.',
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
            'simbolo' => 'símbolo',
            'nome' => 'nome',
            'preco_atual' => 'preço atual',
            'variacao_24h' => 'variação 24h',
            'volume_24h' => 'volume 24h',
            'market_cap' => 'market cap',
            'ativo' => 'ativo',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('simbolo')) {
            $this->merge([
                'simbolo' => strtoupper($this->simbolo),
            ]);
        }
    }
}
