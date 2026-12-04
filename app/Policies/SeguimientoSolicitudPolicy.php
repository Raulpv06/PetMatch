<?php

namespace App\Policies;

use App\Models\SeguimientoSolicitud;
use App\Models\Usuario;

class SeguimientoSolicitudPolicy
{
    public function viewAny(Usuario $user): bool
    {
        return in_array((int) $user->idRol, [1, 2]);
    }

    public function view(Usuario $user, SeguimientoSolicitud $seguimiento): bool
    {
        return in_array((int) $user->idRol, [1, 2]);
    }

    public function create(Usuario $user): bool
    {
        return false;
    }

    public function update(Usuario $user, SeguimientoSolicitud $seguimiento): bool
    {
        return false;
    }

    public function delete(Usuario $user, SeguimientoSolicitud $seguimiento): bool
    {
        return (int) $user->idRol === 1;
    }

    public function deleteAny(Usuario $user): bool
    {
        return (int) $user->idRol === 1;
    }
}