<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category_id' => [
                'required',
                'integer',
                'exists:categories,id',
            ],

            'title' => [
                'required',
                'string',
                'min:3',
                'max:180',
            ],

            'isbn' => [
                'required',
                'string',
                'min:10',
                'max:20',

                Rule::unique('books', 'isbn')
                    ->ignore($this->route('book')),
            ],

            'publication_year' => [
                'required',
                'integer',
                'min:1000',
                'max:' . now()->year,
            ],

            'stock' => [
                'required',
                'integer',
                'min:0',
                'max:100000',
            ],

            'price' => [
                'required',
                'numeric',
                'min:0',
                'max:99999999.99',
            ],

            'description' => [
                'nullable',
                'string',
                'max:2000',
            ],

            'authors' => [
                'required',
                'array',
                'min:1',
            ],

            'authors.*' => [
                'integer',
                'distinct',
                'exists:authors,id',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' =>
                'Selecciona una categoría.',

            'category_id.exists' =>
                'La categoría seleccionada no existe.',

            'title.required' =>
                'El título es obligatorio.',

            'title.min' =>
                'El título debe contener al menos 3 caracteres.',

            'isbn.required' =>
                'El ISBN es obligatorio.',

            'isbn.unique' =>
                'El ISBN ya está registrado en otro libro.',

            'publication_year.required' =>
                'El año de publicación es obligatorio.',

            'publication_year.max' =>
                'El año de publicación no puede ser futuro.',

            'stock.required' =>
                'El stock es obligatorio.',

            'stock.min' =>
                'El stock no puede ser negativo.',

            'price.required' =>
                'El precio es obligatorio.',

            'price.min' =>
                'El precio no puede ser negativo.',

            'authors.required' =>
                'Selecciona al menos un autor.',

            'authors.min' =>
                'Selecciona al menos un autor.',

            'authors.*.exists' =>
                'Uno de los autores seleccionados no existe.',
        ];
    }

    public function attributes(): array
    {
        return [
            'category_id' => 'categoría',
            'publication_year' => 'año de publicación',
            'authors' => 'autores',
        ];
    }
}