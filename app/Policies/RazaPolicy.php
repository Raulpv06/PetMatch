<?php

namespace App\Policies;

use App\Models\Raza;
use App\Models\Usuario;

class RazaPolicy
{
    public function viewAny(Usuario $user): bool
    {
        return in_array((int) $user->idRol, [1, 2, 3]);
    }

    public function view(Usuario $user, Raza $raza): bool
    {
        return in_array((int) $user->idRol, [1, 2, 3]);
    }

    public function create(Usuario $user): bool
    {
        return (int) $user->idRol === 1;
    }

    public function update(Usuario $user, Raza $raza): bool
    {
        return (int) $user->idRol === 1;
    }

    public function delete(Usuario $user, Raza $raza): bool
    {
        return ! $raza->mascotas()->exists() && (int) $user->idRol === 1;
    }

    public function deleteAny(Usuario $user): bool
    {
        return (int) $user->idRol === 1;
    }
}