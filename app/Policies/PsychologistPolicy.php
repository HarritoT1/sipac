<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Psychologist;
use Illuminate\Auth\Access\Response;

class PsychologistPolicy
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
        if ($user->role?->slug === 'administrator') {
            return true;
        }

        return null;
    }

    public function view(User $user, Psychologist $psychologist): Response
    {
        if ($user->role?->slug === 'psychologist') {
            return $this->checkOwnProfile($user, $psychologist);
        }

        // Aquí entra el usuario paciente, sabemos que el admin tiene acceso a todas las acciones.
        return Response::allow();
    }

    public function showUpdate(User $user, Psychologist $psychologist): Response
    {
        return $this->checkOwnProfile($user, $psychologist);
    }

    public function update(User $user, Psychologist $psychologist): Response
    {
        return $this->checkOwnProfile($user, $psychologist);
    }

    private function checkOwnProfile(User $user, Psychologist $psychologist): Response
    {
        return $user->psychologist && $user->psychologist->id === $psychologist->id ? Response::allow() : Response::deny('No tienes permiso para gestionar este perfil.');
    }
}
