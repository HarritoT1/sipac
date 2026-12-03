<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\CreateSessionRecordRequest;
use App\Http\Requests\UpdateSessionRecordRequest;
use Illuminate\Support\Facades\Auth;
use App\Models\Appointment;
use App\Models\SessionRecord;

class SessionRecordController extends Controller
{
    public function store(CreateSessionRecordRequest $request)
    {
        $data = $request->validated();

        $appointment = Appointment::findOrFail($data['appointment_id']);

        $userAuth = Auth::user();
        $userAuth->load('psychologist');

        abort_if(!$userAuth->psychologist, 403, 'Acceso denegado.');

        // Verifica que la cita pertenezca al psicólogo autenticado antes de crear el registro de sesión.
        abort_if($appointment->psychologist_id !== $userAuth->psychologist->id, 403, 'Acceso denegado.');

        if ($appointment->status !== 'completed') return redirect()->back()->withErrors(['error' => 'No se puede registrar una sesión terapéutica para una cita que no ha sido completada.']);

        if (SessionRecord::where('appointment_id', $appointment->id)->exists()) return redirect()->back()->withErrors(['error' => 'Ya existe un registro de sesión terapéutica para esta cita.']);

        //dd($data);
        try {
            $sessionRecord = SessionRecord::create($data);
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->withErrors(['error' => 'Ocurrió un error al registrar la sesión terapéutica. Por favor, inténtelo nuevamente.']);
        }

        return redirect()->route('query_session', ['sessionRecord' => $sessionRecord->id])->with('success', 'Registro de sesión terapéutica exitoso.');
    }

    public function show(SessionRecord $sessionRecord)
    {
        $sessionRecord->load('appointment.patient.user');

        $patientSessions = SessionRecord::whereHas('appointment', function ($query) use ($sessionRecord) {
            $query->where('patient_id', $sessionRecord->appointment->patient->id);
        })->oldest()->get();

        //Enumerando las sesiones del paciente para mostrar el número de sesión en la vista.
        $patientSessions->map(function ($session, $index) {
            $session->number = $index + 1;
            return $session;
        });

        $patientSessionNumber = $patientSessions->firstWhere('id', $sessionRecord->id)?->number;

        //dd($patientSessionNumber);

        if (!$patientSessionNumber) {
            return redirect()->back()->withErrors(['error' => 'No se encontró la sesión terapéutica solicitada.']);
        }

        $data = [
            'modality' => Helpers::$modality,
            'modalityColors' => Helpers::$modalityColors
        ];

        $view = null;

        $userAuth = Auth::user();
        $userAuth->load('role', 'psychologist', 'patient');

        // Decide que vista mostrar dependiendo del rol del usuario autenticado.
        switch ($userAuth->role->slug) {
            case 'psychologist':
                $view = 'psychologist.psycho_detalle_session';
                break;
            case 'patient':
                $view = 'patient.patient_detalle_session';
                break;
            default:
                abort(403, 'Acceso denegado.');
                break;
        }

        //dd($userAuth);
        return view($view)->with('sessionRecord', $sessionRecord)->with('userAuth', $userAuth)->with($data)->with('patientSessionNumber', $patientSessionNumber);
    }

    public function showUpdate(SessionRecord $sessionRecord)
    {
        $sessionRecord->load('appointment.patient.user');

        $userAuth = Auth::user();
        $userAuth->load('psychologist');

        abort_if(!$userAuth->psychologist, 403, 'Acceso denegado.');

        return view('psychologist.psycho_actualizar_session')->with('sessionRecord', $sessionRecord)->with('userAuth', $userAuth);
    }

    public function update(SessionRecord $sessionRecord, UpdateSessionRecordRequest $request)
    {
        $data = $request->validated();
        try {
            $sessionRecord->update($data);
        } catch (\Throwable $th) {
            redirect()->back()->withErrors(['error' => 'Ocurrio un error al actualizar la sesión terapéutica. Por favor, inténtelo nuevamente.']);
        }

        return redirect()->route('query_session', ['sessionRecord' => $sessionRecord->id])->with('success', 'Actualización de sesión terapéutica exitosa.');
    }

    public function destroy(SessionRecord $sessionRecord)
    {
        $appointmentId = $sessionRecord->appointment_id;
        try {
            $sessionRecord->delete();
        } catch (\Throwable $th) {
            return redirect()->back()->withErrors(['error' => 'La sesión terapéutica no pudo ser eliminada, intente nuevamente.']);
        }

        return redirect()->route('query_appointment', $appointmentId)->with('message', 'Sesión terapéutica eliminada exitosamente.');
    }
}
