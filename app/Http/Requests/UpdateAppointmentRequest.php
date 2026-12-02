<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use App\Http\Controllers\Helpers;

class UpdateAppointmentRequest extends FormRequest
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
            'status' => Helpers::emptyToNull($this->input('status')),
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
            'status' => 'required|string|in:scheduled,completed,cancelled,absent',
            'modality' => 'required|string|in:online,in_person',
            'reason' => 'required|string|min:5|max:5000',
        ];
    }

    public function messages()
    {
        return [
            'status.required' => 'El estado de la cita es requerido.',
            'status.string' => 'El estado de la cita debe ser una cadena de texto.',
            'status.in' => 'El estado de la cita debe ser programada, completada, cancelada o inasistida.',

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
