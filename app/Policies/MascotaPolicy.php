<?php

namespace App\Policies;

use App\Models\Mascota;
use App\Models\Usuario;

class MascotaPolicy
{
    public function viewAny(Usuario $user): bool
    {
        return in_array((int) $user->idRol, [1, 2, 3]);
    }

    public function view(Usuario $user, Mascota $mascota): bool
    {
        return in_array((int) $user->idRol, [1, 2, 3]);
    }

    public function create(Usuario $user): bool
    {
        return in_array((int) $user->idRol, [1, 2]);
    }

    public function update(Usuario $user, Mascota $mascota): bool
    {
        return in_array((int) $user->idRol, [1, 2, 3]);
    }

    public function delete(Usuario $user, Mascota $mascota): bool
    {
        if ($mascota->solicitudes()->exists()) {
            return false;
        }

        return (int) $user->idRol === 1;
    }

    public function deleteAny(Usuario $user): bool
    {
        return (int) $user->idRol === 1;
    }
}