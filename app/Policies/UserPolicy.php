<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;

class UserPolicy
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

    public function destroy(User $user, User $deletedUser): Response
    {
        // El usuario autenticado es un psicólogo.
        if ($deletedUser->role?->slug !== 'patient') return Response::deny('Los psicólogos solo pueden borrar usuarios pacientes.');

        return Response::allow();
    }

    public function deleteAvatar(User $user, User $deletedAvatarUser): Response
    {
        // El usuario autenticado es un psicólogo.
        if ($user->role?->slug === 'psychologist') {
            if ($deletedAvatarUser->role?->slug === 'patient') return Response::allow();

            return $user->id === $deletedAvatarUser->id ? Response::allow() : Response::deny('Solo puedes eliminar tu propio avatar, o el de cualquier paciente.');
        }

        // Aquí el usuario autenticado es un paciente.
        return $user->id === $deletedAvatarUser->id ? Response::allow() : Response::deny('Solo puedes eliminar tu propio avatar.');
    }
}
