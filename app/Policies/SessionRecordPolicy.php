<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Appointment;
use App\Models\SessionRecord;
use Illuminate\Auth\Access\Response;

class SessionRecordPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    public function show(User $user, SessionRecord $session): Response
    {
        return $this->checkOwnAppointment($user, $session->appointment);
    }

    public function store(User $user, Appointment $appointment): Response
    {
        return $this->checkOwnAppointment($user, $appointment);
    }

    public function showUpdate(User $user, SessionRecord $session): Response
    {
        return $this->checkOwnAppointment($user, $session->appointment);
    }

    public function update(User $user, SessionRecord $session): Response
    {
        return $this->checkOwnAppointment($user, $session->appointment);
    }

    public function destroy(User $user, SessionRecord $session): Response
    {
        return $this->checkOwnAppointment($user, $session->appointment);
    }

    private function checkOwnAppointment(User $user, Appointment $appointment): Response
    {
        return $user->psychologist?->id === $appointment->psychologist_id || $user->patient?->id === $appointment->patient_id ? Response::allow() : Response::deny('Esta sesión terapéutica no te pertenece.');
    }
}
