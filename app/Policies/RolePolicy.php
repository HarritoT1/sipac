<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;

class RolePolicy
{
    public function accessAdminRoutes(User $user): Response
    {
        return $this->checkRole($user, 'administrator', 'Ruta solo para administradores.');
    }

    public function accessPsychologistRoutes(User $user): Response
    {
        return $this->checkRole($user, 'psychologist', 'Ruta solo para psicólogos.');
    }

    public function accessPatientRoutes(User $user): Response
    {
        return $this->checkRole($user, 'patient', 'Ruta solo para pacientes.');
    }

    private function checkRole(User $user, string $expectedSlug, string $denyMessage): Response
    {
        return $user->role?->slug === $expectedSlug
            ? Response::allow()
            : Response::deny($denyMessage);
    }

    public function accessAdminAndPsychologistRoutes(User $user): Response
    {
        return $user->role?->slug === 'administrator' || $user->role?->slug === 'psychologist'
            ? Response::allow()
            : Response::deny('Ruta solo para administradores y psicólogos.');
    }

    public function accessPsychologistAndPatientRoutes(User $user): Response
    {
        return $user->role?->slug === 'psychologist' || $user->role?->slug === 'patient'
            ? Response::allow()
            : Response::deny('Ruta solo para psicólogos y pacientes.');
    }
}
