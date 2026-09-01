<?php

namespace App\Policies;

use App\Models\Categoria;
use App\Models\User;

class CategoriaPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('ver_categorias');
    }

    public function view(User $user, Categoria $categoria): bool
    {
        return $user->can('ver_categorias');
    }

    public function create(User $user): bool
    {
        return $user->can('crear_categorias');
    }

    public function update(User $user, Categoria $categoria): bool
    {
        return $user->can('editar_categorias');
    }

    public function delete(User $user, Categoria $categoria): bool
    {
        return $user->can('eliminar_categorias');
    }

    public function restore(User $user, Categoria $categoria): bool
    {
        return $user->can('eliminar_categorias');
    }

    public function forceDelete(User $user, Categoria $categoria): bool
    {
        return $user->can('eliminar_categorias');
    }
}
