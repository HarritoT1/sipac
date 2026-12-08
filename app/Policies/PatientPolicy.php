<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Patient;
use Illuminate\Auth\Access\Response;

class PatientPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    public function before(User $user, $ability): ?bool
    {
        // Allow administrators to perform any action
        if ($user->role?->slug === 'administrator' || $user->role?->slug === 'psychologist') {
            return true; // Ya no comprueba con el método correspondiente de la política, ya que los administradores y psicólogos tienen acceso completo a todas las acciones.
        }

        return null; // Comprueba con el método correspondiente de la política si el usuario no es administrador ni psicólogo.
    }

    public function view(User $user, Patient $patient): Response
    {
        return $this->checkOwnProfile($user, $patient);
    }

    public function showUpdate(User $user, Patient $patient): Response
    {
        return $this->checkOwnProfile($user, $patient);
    }

    public function update(User $user, Patient $patient): Response
    {
        return $this->checkOwnProfile($user, $patient);
    }

    private function checkOwnProfile(User $user, Patient $patient): Response
    {
        // Sabemos que el usuario es un paciente, entonces verificamos si el perfil que desea gestionar es el suyo propio.
        return $user->patient && $user->patient->id === $patient->id ? Response::allow() : Response::deny('No tienes permiso para gestionar este perfil.');
    }
}
