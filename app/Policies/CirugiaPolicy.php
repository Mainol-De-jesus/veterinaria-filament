<?php

namespace App\Policies;

use App\Models\Cirugia;
use App\Models\User;

class CirugiaPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('ver_cirugias');
    }

    public function view(User $user, Cirugia $cirugia): bool
    {
        return $user->can('ver_cirugias');
    }

    public function create(User $user): bool
    {
        return $user->can('crear_cirugias');
    }

    public function update(User $user, Cirugia $cirugia): bool
    {
        return $user->can('editar_cirugias');
    }

    public function delete(User $user, Cirugia $cirugia): bool
    {
        return $user->can('editar_cirugias');
    }

    public function restore(User $user, Cirugia $cirugia): bool
    {
        return $user->can('editar_cirugias');
    }

    public function forceDelete(User $user, Cirugia $cirugia): bool
    {
        return $user->can('editar_cirugias');
    }
}
