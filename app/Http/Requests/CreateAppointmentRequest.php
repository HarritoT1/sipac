<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use App\Http\Controllers\Helpers;

class CreateAppointmentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'patient_id' => Helpers::emptyToNull($this->input('patient_id')),
            'scheduled_at' => Helpers::emptyToNull($this->input('scheduled_at')),
            'duration' => Helpers::emptyToNull($this->input('duration')),
            'modality' => Helpers::emptyToNull($this->input('modality')),
            'reason' => Helpers::emptyToNull($this->input('reason')),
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
            'patient_id' => 'required|integer|exists:patients,id',
            'scheduled_at' => "required|string|date_format:Y-m-d\TH:i|after_or_equal:now",
            'duration' => 'required|integer|min:15|max:255',
            'modality' => 'required|string|in:online,in_person',
            'reason' => 'required|string|min:5|max:5000',
        ];
    }

    public function messages()
    {
        return [
            'patient_id.required' => 'El paciente es requerido.',
            'patient_id.integer' => 'El paciente debe ser un número entero.',
            'patient_id.exists' => 'El paciente no está registrado.',

            'scheduled_at.required' => 'La fecha y hora son requeridas.',
            'scheduled_at.string' => 'La fecha y hora deben ser una cadena de texto.',
            'scheduled_at.date_format' => 'El formato de la fecha y hora debe ser YYYY-MM-DD HH:mm.',
            'scheduled_at.after_or_equal' => 'La fecha y hora deben ser mayores o iguales a la fecha y hora actual.',

            'duration.required' => 'La duración es requerida.',
            'duration.integer' => 'La duración debe ser un número entero.',
            'duration.min' => 'La duración debe tener al menos :min minutos.',
            'duration.max' => 'La duración debe tener máximo :max minutos.',

            'modality.required' => 'La modalidad es requerida.',
            'modality.string' => 'La modalidad debe ser una cadena de texto.',
            'modality.in' => 'La modalidad debe ser virtual o presencial.',

            'reason.required' => 'El motivo es requerido.',
            'reason.string' => 'El motivo debe ser una cadena de texto.',
            'reason.min' => 'El motivo debe tener al menos :min caracteres.',
            'reason.max' => 'El motivo debe tener máximo :max caracteres.',
        ];
    }
}
