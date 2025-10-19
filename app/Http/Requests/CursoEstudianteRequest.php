<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CursoEstudianteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
{
    return [
        'estudiante_id' => [
            'required',
            'exists:estudiantes,id',
            Rule::unique('curso_estudiantes')
                ->where(function ($query) {
                    return $query->where('curso_id', $this->curso_id);
                })
                ->ignore($this->curso_estudiante), // Ignora el registro actual
        ],
        'curso_id' => 'required|exists:cursos,id',
    ];
}

    public function messages(): array
    {
        return [
            'estudiante_id.required' => 'Debes seleccionar un estudiante.',
            'curso_id.required' => 'Debes seleccionar un curso.',
            'estudiante_id.unique' => 'Este estudiante ya está inscrito en el curso seleccionado.',
        ];
    }
}
