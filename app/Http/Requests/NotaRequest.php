<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NotaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'titulo' => 'required|string|max:120',
            'contenido' => 'required|string',
            'categoria' => 'required|in:Personal,Trabajo,Estudio,Ideas',
            'fijado' => 'sometimes|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'titulo.required' => 'El título es obligatorio.',
            'titulo.max' => 'El título no puede superar los 120 caracteres.',
            'contenido.required' => 'El contenido es obligatorio.',
            'categoria.required' => 'Debes elegir una categoría.',
            'categoria.in' => 'La categoría seleccionada no es válida.',
        ];
    }
}