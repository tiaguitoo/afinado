<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InstrumentoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    public function rules(): array
    {
        $criar = $this->isMethod('post');

        return [
            'nome'         => ['required', 'string', 'min:3', 'max:120'],
            'marca'        => ['required', 'string', 'min:2', 'max:80'],
            'modelo'       => ['nullable', 'string', 'max:80'],
            'descricao'    => ['required', 'string', 'min:20', 'max:3000'],
            'preco'        => ['required', 'numeric', 'min:0.01', 'max:99999.99'],
            'stock'        => ['required', 'integer', 'min:0', 'max:100000'],
            'estado'       => ['required', 'in:novo,usado'],
            'categoria_id' => ['required', 'exists:categorias,id'],
            'imagem'       => [$criar ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'nome.required'         => 'Indique o nome do instrumento.',
            'nome.min'              => 'O nome deve ter pelo menos :min caracteres.',
            'marca.required'        => 'Indique a marca.',
            'marca.min'             => 'A marca deve ter pelo menos :min caracteres.',
            'descricao.required'    => 'Escreva uma descrição para o instrumento.',
            'descricao.min'         => 'A descrição deve ter pelo menos :min caracteres, para ajudar quem compra.',
            'preco.required'        => 'Indique o preço.',
            'preco.numeric'         => 'O preço tem de ser um número (ex.: 129.90).',
            'preco.min'             => 'O preço tem de ser superior a zero.',
            'stock.required'        => 'Indique o stock disponível.',
            'stock.integer'         => 'O stock tem de ser um número inteiro.',
            'stock.min'             => 'O stock não pode ser negativo.',
            'estado.in'             => 'Escolha entre novo ou usado.',
            'categoria_id.required' => 'Escolha uma categoria.',
            'categoria_id.exists'   => 'Essa categoria já não existe.',
            'imagem.required'       => 'Adicione uma imagem do instrumento.',
            'imagem.image'          => 'O ficheiro tem de ser uma imagem.',
            'imagem.mimes'          => 'A imagem tem de ser JPG, PNG ou WebP.',
            'imagem.max'            => 'A imagem não pode ter mais de 2 MB.',
        ];
    }
}
