<?php

namespace App\Policies;

use App\Models\Adoptante;
use App\Models\Usuario;

class AdoptantePolicy
{
    public function viewAny(Usuario $user): bool
    {
        return in_array((int) $user->idRol, [1, 2]);
    }

    public function view(Usuario $user, Adoptante $adoptante): bool
    {
        return in_array((int) $user->idRol, [1, 2]);
    }

    public function create(Usuario $user): bool
    {
        return in_array((int) $user->idRol, [1, 2]);
    }

    public function update(Usuario $user, Adoptante $adoptante): bool
    {
        return in_array((int) $user->idRol, [1, 2]);
    }

    public function delete(Usuario $user, Adoptante $adoptante): bool
    {
        if ($adoptante->solicitudes()->exists()) {
            return false;
        }

        return (int) $user->idRol === 1;
    }

    public function deleteAny(Usuario $user): bool
    {
        return (int) $user->idRol === 1;
    }
}