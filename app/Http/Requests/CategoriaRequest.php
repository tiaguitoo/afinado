<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoriaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    public function rules(): array
    {
        return [
            'nome' => [
                'required', 'string', 'min:3', 'max:60',
                Rule::unique('categorias', 'nome')->ignore($this->route('categoria')),
            ],
            'descricao' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'nome.required' => 'Indique o nome da categoria.',
            'nome.min'      => 'O nome deve ter pelo menos :min caracteres.',
            'nome.unique'   => 'Já existe uma categoria com esse nome.',
            'descricao.max' => 'A descrição não pode ter mais de :max caracteres.',
        ];
    }
}
