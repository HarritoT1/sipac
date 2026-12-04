<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Appointment;
use App\Http\Requests\CreateAppointmentRequest;
use App\Http\Requests\UpdateAppointmentRequest;
use App\Models\Notification;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class AppointmentController extends Controller
{

    public function store(CreateAppointmentRequest $request)
    {
        $userAuth = Auth::user();
        $userAuth->load('psychologist');

        abort_if(!$userAuth->psychologist, 403, 'Acceso denegado.');

        $data = $request->validated();

        $data['psychologist_id'] = $userAuth->psychologist->id;

        $startAt = Carbon::parse($data['scheduled_at']);
        $finishAt = $startAt->copy()->addMinutes((int) $data['duration']);

        $appointments = Appointment::where('psychologist_id', $userAuth->psychologist->id)
            ->whereDate('scheduled_at', '>=', $startAt->copy()->startOfDay())
            ->where('status', 'scheduled')
            ->get();

        $conflictingAppointment = $appointments->first(function (Appointment $appointment) use ($startAt, $finishAt) {
            $existingStart = $appointment->scheduled_at;
            $existingFinish = $appointment->scheduled_at->copy()->addMinutes($appointment->duration);

            // Retorna true si los rangos chocan (permite que una cita empiece justo cuando termina otra).
            return $startAt->lt($existingFinish) && $finishAt->gt($existingStart);
        });

        if ($conflictingAppointment) {
            // Hay choque de horario:
            $startConflicting = $conflictingAppointment->scheduled_at->locale('es')->isoFormat('DD/MM/YYYY HH:mm');
            $finishConflicting = $conflictingAppointment->scheduled_at->copy()->addMinutes($conflictingAppointment->duration)->locale('es')->isoFormat('DD/MM/YYYY HH:mm');

            return redirect()->back()->withInput()->withErrors(['error' => 'El horario de la cita que intenta crear, se superpone con su cita programada para el: ' . $startConflicting . ' que finaliza el: ' . $finishConflicting . '.']);
        }

        try {
            $newAppointment = DB::transaction(function () use ($data) {
                $temp = Appointment::create($data);

                // Creando notificación de cita 24 horas antes, solo si para la cita recién creada faltan más o igual a 24 horas.
                if (now()->diffInHours($temp->scheduled_at) >= 24) {
                    Notification::create([
                        'day_of_notification' => $temp->scheduled_at->copy()->subDay(),
                        'appointment_id' => $temp->id
                    ]);
                }

                return $temp;
            });
        } catch (\Throwable $th) {
            return redirect()->back()->withErrors(['error' => 'La cita no pudo ser creada, intente nuevamente.']);
        }

        return redirect()->route('query_appointment', $newAppointment->id)->with('message', 'Cita creada exitosamente.');
    }

    public function show(Appointment $appointment)
    {
        $appointment->load('psychologist.user', 'patient.user', 'session_record');

        $data = [
            'status' => Helpers::$status,
            'statusColors' => Helpers::$statusColors,
            'modality' => Helpers::$modality,
            'modalityColors' => Helpers::$modalityColors
        ];

        $view = null;

        $userAuth = Auth::user();
        $userAuth->load('role', 'psychologist', 'patient');

        // Decide que vista mostrar dependiendo del rol del usuario autenticado.
        switch ($userAuth->role->slug) {
            case 'psychologist':
                $view = 'psychologist.psycho_detalle_cita';
                break;
            case 'patient':
                $view = 'patient.patient_detalle_cita';
                break;
            default:
                abort(403, 'Acceso denegado.');
                break;
        }

        //dd($userAuth);
        return view($view)->with('appointment', $appointment)->with('userAuth', $userAuth)->with($data);
    }

    public function showUpdate(Appointment $appointment)
    {
        $appointment->load('patient.user');

        $userAuth = Auth::user();
        $userAuth->load('psychologist');

        abort_if(!$userAuth->psychologist, 403, 'Acceso denegado.');

        //dd($userAuth);
        return view('psychologist.psycho_actualizar_cita')->with('appointment', $appointment)->with('userAuth', $userAuth);
    }

    public function update(Appointment $appointment, UpdateAppointmentRequest $request)
    {
        $data = $request->validated();

        try {
            DB::transaction(function () use ($data, $appointment) {
                if ($data['status'] !== 'scheduled' && $appointment->notification) {
                    // la notificación tiene sentido solo si la cita está programada, si se cancela, se completa o inasistio el paciente, la notificación ya no tiene sentido.
                    $appointment->notification->delete();
                }
                $appointment->update($data);
            });
        } catch (\Throwable $th) {
            return redirect()->back()->withErrors(['error' => 'La cita no pudo ser actualizada, intente nuevamente.']);
        }

        return redirect()->route('query_appointment', $appointment->id)->with('message', 'Cita actualizada exitosamente.');
    }

    public function findAll(Request $request)
    {
        $userAuth = Auth::user();
        $userAuth->load(['role', 'psychologist', 'patient']);

        abort_if(!$userAuth->psychologist && !$userAuth->patient, 403, 'Acceso denegado.');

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

        if ($userAuth->psychologist) {
            $appointmentsQuery->join('patients', 'appointments.patient_id', '=', 'patients.id')->join('users', 'patients.user_id', '=', 'users.id');

            $appointmentsQuery->where('appointments.psychologist_id', $userAuth->psychologist->id);
        } else {
            $appointmentsQuery->join('psychologists', 'appointments.psychologist_id', '=', 'psychologists.id')->join('users', 'psychologists.user_id', '=', 'users.id');

            $appointmentsQuery->where('appointments.patient_id', $userAuth->patient->id);
        }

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

        $view = null;

        switch ($userAuth->role->slug) {
            case 'psychologist':
                $view = 'psychologist.psycho_citas';
                break;
            case 'patient':
                $view = 'patient.patient_citas';
                break;
            default:
                abort(403, 'Acceso denegado.');
                break;
        }

        return view($view, [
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
            return redirect()->back()->withErrors(['error' => 'La cita no pudo ser eliminada, intente nuevamente.']);
        }

        return redirect()->route('psycho_citas')->with('message', "Cita eliminada exitosamente.");
    }

    public function report(Appointment $appointment)
    {
        $appointment->load(['patient.user', 'psychologist.user']);

        $appointment->psychologist->specialty = implode(' / ', explode(',', $appointment->psychologist->specialty));

        $pdf = Pdf::loadView('pdfs.cita', ['appointment' => $appointment, 'status' => Helpers::$status, 'modality' => Helpers::$modality]);

        // Para abrirlo en el navegador:
        return $pdf->stream('cita_' . $appointment->scheduled_at->format('Y_m_d_H_i') . '.pdf');
    }
}
