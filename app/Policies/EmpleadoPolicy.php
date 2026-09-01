<?php

namespace App\Policies;

use App\Models\Empleado;
use App\Models\User;

class EmpleadoPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('ver_empleados');
    }

    public function view(User $user, Empleado $empleado): bool
    {
        return $user->can('ver_empleados');
    }

    public function create(User $user): bool
    {
        return $user->can('crear_empleados');
    }

    public function update(User $user, Empleado $empleado): bool
    {
        return $user->can('editar_empleados');
    }

    public function delete(User $user, Empleado $empleado): bool
    {
        return $user->can('eliminar_empleados');
    }

    public function restore(User $user, Empleado $empleado): bool
    {
        return $user->can('eliminar_empleados');
    }

    public function forceDelete(User $user, Empleado $empleado): bool
    {
        return $user->can('eliminar_empleados');
    }
}
