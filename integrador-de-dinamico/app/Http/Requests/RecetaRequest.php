<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class RecetaRequest extends FormRequest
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
            'medicamento_id' => 'required|integer|exists:medicamentos,id',
            'paciente' => 'required|string|max:100',
            'medico' => 'required|string|max:100',
            'fecha_emision' => 'required|date|before_or_equal:today',
            'dosis' => 'required|string|max:150',
            'indicaciones' => 'nullable|string|max:1000',
        ];
    }
     public function messages(): array
    {
        return [
            'medicamento_id.required' => 'Debe seleccionar un medicamento.',
            'medicamento_id.integer' => 'El medicamento seleccionado no es válido.',
            'medicamento_id.exists' => 'El medicamento seleccionado no existe.',
             //------------------------------------------------------_-
            'paciente.required' => 'El nombre del paciente es obligatorio.',
            'paciente.max' => 'El nombre del paciente no puede superar los 100 caracteres.',
             //---------------------------------------------
            'medico.required' => 'El nombre del médico es obligatorio.',
            'medico.max' => 'El nombre del médico no puede superar los 100 caracteres.',
             //---------------------------------------------------
            'fecha_emision.required' => 'La fecha de emisión es obligatoria.',
            'fecha_emision.date' => 'La fecha de emisión no es válida.',
            'fecha_emision.before_or_equal' => 'La fecha de emisión no puede ser futura.',
             //----------------------------------------------------------
            'dosis.required' => 'La dosis es obligatoria.',
            'dosis.max' => 'La dosis no puede superar los 150 caracteres.',
            //------------------------------------------------------
            'indicaciones.max' => 'Las indicaciones no pueden superar los 1000 caracteres.',
        ];
    }
}


