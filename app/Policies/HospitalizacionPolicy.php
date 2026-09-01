<?php

namespace App\Policies;

use App\Models\Hospitalizacion;
use App\Models\User;

class HospitalizacionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('ver_hospitalizaciones');
    }

    public function view(User $user, Hospitalizacion $hospitalizacion): bool
    {
        return $user->can('ver_hospitalizaciones');
    }

    public function create(User $user): bool
    {
        return $user->can('crear_hospitalizaciones');
    }

    public function update(User $user, Hospitalizacion $hospitalizacion): bool
    {
        return $user->can('editar_hospitalizaciones');
    }

    public function delete(User $user, Hospitalizacion $hospitalizacion): bool
    {
        return $user->can('editar_hospitalizaciones');
    }

    public function restore(User $user, Hospitalizacion $hospitalizacion): bool
    {
        return $user->can('editar_hospitalizaciones');
    }

    public function forceDelete(User $user, Hospitalizacion $hospitalizacion): bool
    {
        return $user->can('editar_hospitalizaciones');
    }
}
