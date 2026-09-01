<?php

namespace App\Policies;

use App\Models\Cita;
use App\Models\User;

class CitaPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('ver_citas');
    }

    public function view(User $user, Cita $cita): bool
    {
        return $user->can('ver_citas');
    }

    public function create(User $user): bool
    {
        return $user->can('crear_citas');
    }

    public function update(User $user, Cita $cita): bool
    {
        return $user->can('editar_citas');
    }

    public function delete(User $user, Cita $cita): bool
    {
        return $user->can('eliminar_citas');
    }

    public function restore(User $user, Cita $cita): bool
    {
        return $user->can('eliminar_citas');
    }

    public function forceDelete(User $user, Cita $cita): bool
    {
        return $user->can('eliminar_citas');
    }
}
