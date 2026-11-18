<?php

namespace App\Policies;

use App\Models\Solicitud;
use App\Models\Usuario;

class SolicitudPolicy
{
    public function viewAny(Usuario $user): bool
    {
        return in_array((int) $user->idRol, [1, 2]);
    }

    public function view(Usuario $user, Solicitud $solicitud): bool
    {
        return in_array((int) $user->idRol, [1, 2]);
    }

    public function create(Usuario $user): bool
    {
        return in_array((int) $user->idRol, [1, 2]);
    }

    public function update(Usuario $user, Solicitud $solicitud): bool
    {
        return in_array((int) $user->idRol, [1, 2]);
    }

    public function delete(Usuario $user, Solicitud $solicitud): bool
    {
        return (int) $user->idRol === 1;
    }

    public function deleteAny(Usuario $user): bool
    {
        return (int) $user->idRol === 1;
    }
}