<?php

namespace App\Policies;

use App\Models\Producto;
use App\Models\User;

class ProductoPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('ver_productos');
    }

    public function view(User $user, Producto $producto): bool
    {
        return $user->can('ver_productos');
    }

    public function create(User $user): bool
    {
        return $user->can('crear_productos');
    }

    public function update(User $user, Producto $producto): bool
    {
        return $user->can('editar_productos');
    }

    public function delete(User $user, Producto $producto): bool
    {
        return $user->can('eliminar_productos');
    }

    public function restore(User $user, Producto $producto): bool
    {
        return $user->can('eliminar_productos');
    }

    public function forceDelete(User $user, Producto $producto): bool
    {
        return $user->can('eliminar_productos');
    }
}
