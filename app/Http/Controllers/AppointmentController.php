<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Appointment;

class AppointmentController extends Controller
{
    public function findAll(Request $request)
    {
        $userAuth = Auth::user();
        $userAuth->load('psychologist');

        abort_if(!$userAuth->psychologist, 403, 'Acceso denegado.');

        // Sanitización previa.
        $request->merge([
            'nameOrEmail' => Helpers::emptyToNull($request->query('nameOrEmail')),
            'scheduled_at' => Helpers::emptyToNull($request->query('scheduled_at')),
            'modality' => Helpers::emptyToNull($request->query('modality')),
            'status' => Helpers::emptyToNull($request->query('status')),
            'page' => intval($request->query('page') ?? 1),
        ]);

        // Validación de los datos de entrada.
        $data = $request->validate([
            'nameOrEmail' => 'nullable|string|max:255',
            'scheduled_at' => 'nullable|string|date_format:Y-m-d',
            'modality' => 'nullable|string|in:online,in_person',
            'status' => 'nullable|string|in:scheduled,completed,cancelled,absent',
            'page' => 'required|integer|min:1',
        ], [
            'nameOrEmail.string' => 'El nombre o email debe ser una cadena de texto.',
            'nameOrEmail.max' => 'El nombre o email no puede tener más de 255 caracteres.',
            'scheduled_at.string' => 'La fecha debe ser una cadena de texto.',
            'scheduled_at.date_format' => 'El formato de la fecha debe ser YYYY-MM-DD.',
            'modality.string' => 'La modalidad de la cita debe ser una cadena de texto.',
            'modality.in' => 'La modalidad de la cita debe ser virtual o presencial.',
            'status.string' => 'El estado de la cita debe ser una cadena de texto.',
            'status.in' => 'El estado de la cita debe ser programada, completada, cancelada o inasistente.',
            'page.required' => 'La página es obligatoria.',
            'page.integer' => 'La página debe ser un entero.',
            'page.min' => 'La página debe ser mayor o igual a 1.',
        ]);

        $limit = 6; // Registros por página.

        $appointmentsQuery = Appointment::query();

        $appointmentsQuery->join('patients', 'appointments.patient_id', '=', 'patients.id')->join('users', 'patients.user_id', '=', 'users.id');

        $appointmentsQuery->where('appointments.psychologist_id', $userAuth->psychologist->id);

        $appointmentsQuery->orderBy('appointments.scheduled_at', 'desc');

        $appointmentsQuery->when($data['nameOrEmail'], function ($query) use ($data) {
            $query->where(function ($subQuery) use ($data) { // Todas las condiciones deben estar agrupadas por parentesis logicos.
                $subQuery->where('users.full_name', 'like', '%' . $data['nameOrEmail'] . '%')
                    ->orWhere('users.email', 'like', '%' . $data['nameOrEmail'] . '%');
            });
        })->when($data['scheduled_at'], function ($query) use ($data) {
            $query->whereDate('appointments.scheduled_at', $data['scheduled_at']);
        })->when($data['modality'], function ($query) use ($data) {
            $query->where('appointments.modality', $data['modality']);
        })->when($data['status'], function ($query) use ($data) {
            $query->where('appointments.status', $data['status']);
        });

        $appointmentsQuery->select('appointments.id', 'appointments.scheduled_at', 'appointments.modality', 'appointments.status', 'users.full_name', 'users.avatar_url');

        $appointments = $appointmentsQuery->paginate($limit);

        //dd($appointments->items());

        return view('psychologist.psycho_citas', [
            'userAuth' => $userAuth,
            'appointments' => $appointments,
            'status' => Helpers::$status,
            'statusColors' => Helpers::$statusColors,
            'modality' => Helpers::$modality,
            'modalityColors' => Helpers::$modalityColors
        ]);
    }

    public function destroy(Appointment $appointment)
    {
        try {
            $appointment->delete();
        } catch (\Throwable $th) {
            return redirect()->back()->withErrors('error', 'La cita no pudo ser eliminada, intente nuevamente.');
        }

        return redirect()->route('psycho_citas')->with('message', "Cita eliminada exitosamente.");
    }
}
