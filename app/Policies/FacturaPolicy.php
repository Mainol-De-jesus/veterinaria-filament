<?php

namespace App\Policies;

use App\Models\Factura;
use App\Models\User;

class FacturaPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('ver_facturas');
    }

    public function view(User $user, Factura $factura): bool
    {
        return $user->can('ver_facturas');
    }

    public function create(User $user): bool
    {
        return $user->can('crear_facturas');
    }

    public function update(User $user, Factura $factura): bool
    {
        return $user->can('editar_facturas');
    }

    public function delete(User $user, Factura $factura): bool
    {
        return $user->can('anular_facturas');
    }

    public function restore(User $user, Factura $factura): bool
    {
        return $user->can('anular_facturas');
    }

    public function forceDelete(User $user, Factura $factura): bool
    {
        return $user->can('anular_facturas');
    }
}
