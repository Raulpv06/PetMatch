<?php

namespace App\Policies;

use App\Models\Especie;
use App\Models\Usuario;

class EspeciePolicy
{
    public function viewAny(Usuario $user): bool
    {
        return in_array((int) $user->idRol, [1, 2, 3]);
    }

    public function view(Usuario $user, Especie $especie): bool
    {
        return in_array((int) $user->idRol, [1, 2, 3]);
    }

    public function create(Usuario $user): bool
    {
        return (int) $user->idRol === 1;
    }

    public function update(Usuario $user, Especie $especie): bool
    {
        return (int) $user->idRol === 1;
    }

    public function delete(Usuario $user, Especie $especie): bool
    {
        return ! $especie->razas()->exists() && (int) $user->idRol === 1;
    }

    public function deleteAny(Usuario $user): bool
    {
        return (int) $user->idRol === 1;
    }
}