<?php

namespace App\Policies;

use App\Models\Mascota;
use App\Models\User;

class MascotaPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('ver_mascotas');
    }

    public function view(User $user, Mascota $mascota): bool
    {
        return $user->can('ver_mascotas');
    }

    public function create(User $user): bool
    {
        return $user->can('crear_mascotas');
    }

    public function update(User $user, Mascota $mascota): bool
    {
        return $user->can('editar_mascotas');
    }

    public function delete(User $user, Mascota $mascota): bool
    {
        return $user->can('eliminar_mascotas');
    }

    public function restore(User $user, Mascota $mascota): bool
    {
        return $user->can('eliminar_mascotas');
    }

    public function forceDelete(User $user, Mascota $mascota): bool
    {
        return $user->can('eliminar_mascotas');
    }
}
