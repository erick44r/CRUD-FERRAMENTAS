<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FerramentaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $imagemRegra = $this->isMethod('post') ? 'required' : 'nullable';

        return [
            'nome'       => 'required|string|min:3|max:100',
            'marca'      => 'required|string|min:2|max:60',
            'categoria'  => 'required|string|min:2|max:60',
            'descricao'  => 'nullable|string|max:500',
            'preco'      => 'required|numeric|min:0',
            'quantidade' => 'required|integer|min:0',
            'imagem'     => "{$imagemRegra}|image|mimes:jpg,jpeg,png,webp|max:2048",
        ];
    }

    public function messages(): array
    {
        return [
            'nome.required'       => 'O nome da ferramenta é obrigatório.',
            'nome.min'            => 'O nome deve ter pelo menos 3 caracteres.',
            'marca.required'      => 'A marca é obrigatória.',
            'categoria.required'  => 'A categoria é obrigatória.',
            'preco.required'      => 'O preço é obrigatório.',
            'preco.numeric'       => 'O preço deve ser um número válido.',
            'quantidade.required' => 'A quantidade é obrigatória.',
            'quantidade.integer'  => 'A quantidade deve ser um número inteiro.',
            'imagem.required'     => 'A imagem da ferramenta é obrigatória.',
            'imagem.image'        => 'O arquivo enviado deve ser uma imagem.',
            'imagem.mimes'        => 'A imagem deve ser JPG, JPEG, PNG ou WEBP.',
            'imagem.max'          => 'A imagem pode ter no máximo 2MB.',
        ];
    }
}