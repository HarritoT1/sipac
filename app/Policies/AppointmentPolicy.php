<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Appointment;
use Illuminate\Auth\Access\Response;

class AppointmentPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    public function report(User $user, Appointment $appointment): Response
    {
        return $user->patient && $user->patient?->id === $appointment->patient_id ? Response::allow() : Response::deny('Esta cita no te pertenece.');
    }

    public function show(User $user, Appointment $appointment): Response
    {
        return $this->checkOwnAppointment($user, $appointment);
    }

    public function destroy(User $user, Appointment $appointment): Response
    {
        return $this->checkOwnAppointment($user, $appointment);
    }

    public function showUpdate(User $user, Appointment $appointment): Response
    {
        return $this->checkOwnAppointment($user, $appointment);
    }

    public function update(User $user, Appointment $appointment): Response
    {
        return $this->checkOwnAppointment($user, $appointment);
    }

    public function showCreateSession(User $user, Appointment $appointment): Response
    {
        return $this->checkOwnAppointment($user, $appointment);
    }

    private function checkOwnAppointment(User $user, Appointment $appointment): Response
    {
        return $user->psychologist?->id === $appointment->psychologist_id || $user->patient?->id === $appointment->patient_id ? Response::allow() : Response::deny('Esta cita no te pertenece.');
    }
}
