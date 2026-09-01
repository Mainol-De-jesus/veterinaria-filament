<?php

namespace App\Policies;

use App\Models\Vacunacion;
use App\Models\User;

class VacunacionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('ver_vacunaciones');
    }

    public function view(User $user, Vacunacion $vacunacion): bool
    {
        return $user->can('ver_vacunaciones');
    }

    public function create(User $user): bool
    {
        return $user->can('crear_vacunaciones');
    }

    public function update(User $user, Vacunacion $vacunacion): bool
    {
        return $user->can('editar_vacunaciones');
    }

    public function delete(User $user, Vacunacion $vacunacion): bool
    {
        return $user->can('editar_vacunaciones');
    }

    public function restore(User $user, Vacunacion $vacunacion): bool
    {
        return $user->can('editar_vacunaciones');
    }

    public function forceDelete(User $user, Vacunacion $vacunacion): bool
    {
        return $user->can('editar_vacunaciones');
    }
}
