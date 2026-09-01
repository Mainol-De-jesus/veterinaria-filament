<?php

namespace App\Policies;

use App\Models\Consulta;
use App\Models\User;

class ConsultaPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('ver_consultas');
    }

    public function view(User $user, Consulta $consulta): bool
    {
        return $user->can('ver_consultas');
    }

    public function create(User $user): bool
    {
        return $user->can('crear_consultas');
    }

    public function update(User $user, Consulta $consulta): bool
    {
        return $user->can('editar_consultas');
    }

    public function delete(User $user, Consulta $consulta): bool
    {
        return $user->can('editar_consultas');
    }

    public function restore(User $user, Consulta $consulta): bool
    {
        return $user->can('editar_consultas');
    }

    public function forceDelete(User $user, Consulta $consulta): bool
    {
        return $user->can('editar_consultas');
    }
}
