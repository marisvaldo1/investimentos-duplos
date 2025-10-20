<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AtualizarPermissoesRequest extends FormRequest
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
            'permissoes' => 'required|array',
            'permissoes.*' => 'exists:permissoes,id',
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
            'permissoes.required' => 'Selecione pelo menos uma permissão.',
            'permissoes.array' => 'As permissões devem ser um array.',
            'permissoes.*.exists' => 'Uma ou mais permissões são inválidas.',
        ];
    }
}

