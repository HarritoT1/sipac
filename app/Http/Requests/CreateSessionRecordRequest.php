<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use App\Http\Controllers\Helpers;
use App\Models\Appointment;
use App\Models\SessionRecord;
use Illuminate\Support\Facades\Gate;

class CreateSessionRecordRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Si tu Policy devuelve Response::deny('Mensaje'), Gate::authorize() lo captura y muestra en la vista 403.
        Gate::authorize('store', [SessionRecord::class, Appointment::findOrFail($this->input('appointment_id'))]);

        return true;
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'diagnosis' => Helpers::emptyToNull($this->input('diagnosis')),
            'clinical_history' => Helpers::emptyToNull($this->input('clinical_history')),
            'treatment' => Helpers::emptyToNull($this->input('treatment')),
            'medications' => Helpers::emptyToNull($this->input('medications')),
            'psychological_evaluation' => Helpers::emptyToNull($this->input('psychological_evaluation')),
            'therapy_notes' => Helpers::emptyToNull($this->input('therapy_notes')),
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'appointment_id' => 'required|exists:appointments,id',
            'diagnosis' => 'required|string|max:2000',
            'clinical_history' => 'nullable|string|max:2000',
            'treatment' => 'nullable|string|max:2000',
            'medications' => 'nullable|string|max:2000',
            'psychological_evaluation' => 'required|string|max:2000',
            'therapy_notes' => 'nullable|string|max:2000',
        ];
    }

    public function messages()
    {
        return [
            'diagnosis.required' => 'El diagnóstico es requerido.',
            'diagnosis.string' => 'El diagnóstico debe ser una cadena de texto.',
            'diagnosis.max' => 'El diagnóstico no puede tener más de 2000 caracteres.',

            'clinical_history.string' => 'El historial clínico debe ser una cadena de texto.',
            'clinical_history.max' => 'El historial clínico no puede tener más de 2000 caracteres.',

            'treatment.string' => 'El tratamiento debe ser una cadena de texto.',
            'treatment.max' => 'El tratamiento no puede tener más de 2000 caracteres.',

            'medications.string' => 'Las medicaciones debe ser una cadena de texto.',
            'medications.max' => 'Las medicaciones no puede tener más de 2000 caracteres.',

            'psychological_evaluation.required' => 'La evaluación psicológica es requerida.',
            'psychological_evaluation.string' => 'La evaluación psicológica debe ser una cadena de texto.',
            'psychological_evaluation.max' => 'La evaluación psicológica no puede tener más de 2000 caracteres.',

            'therapy_notes.string' => 'Las notas de terapia debe ser una cadena de texto.',
            'therapy_notes.max' => 'Las notas de terapia no puede tener más de 2000 caracteres.',
        ];
    }
}
