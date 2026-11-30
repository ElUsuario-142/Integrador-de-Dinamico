<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class MedicamentoRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nombre' => 'required|string|max:100',
            'descripcion' => 'nullable|string|max:1000',
            'laboratorio' => 'required|string|max:100',
            'precio' => 'required|numeric|min:0|max:9999999999.99',
            'stock' => 'required|integer|min:0|max:2147483647',
            'vencimiento' => 'required|date',
        ];
    }
    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.max' => 'El nombre no puede superar los 100 caracteres.',
            //-------------------------------------
            'descripcion.max' => 'La descripción no puede superar los 1000 caracteres.',
            //-------------------------------------
            'laboratorio.required' => 'El laboratorio es obligatorio.',
            'laboratorio.max' => 'El laboratorio no puede superar los 100 caracteres.',
            //-------------------------------------
            'precio.required' => 'El precio es obligatorio.',
            'precio.numeric' => 'El precio debe ser numérico.',
            'precio.min' => 'El precio no puede ser negativo.',
            'precio.max' => 'El precio supera el límite permitido.',
            //-------------------------------------
            'stock.required' => 'El stock es obligatorio.',
            'stock.integer' => 'El stock debe ser un número entero.',
            'stock.min' => 'El stock no puede ser negativo.',
            'stock.max' => 'El stock supera el límite permitido.',
            //-------------------------------------
            'vencimiento.required' => 'La fecha de vencimiento es obligatoria.',
            'vencimiento.date' => 'La fecha de vencimiento no es válida.',
        ];
    }
}
