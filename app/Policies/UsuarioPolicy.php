<?php

namespace App\Policies;

use App\Models\Usuario;

class UsuarioPolicy
{
    public function viewAny(Usuario $user): bool
    {
        return (int) $user->idRol === 1;
    }

    public function view(Usuario $user, Usuario $model): bool
    {
        return (int) $user->idRol === 1;
    }

    public function create(Usuario $user): bool
    {
        return (int) $user->idRol === 1;
    }

    public function update(Usuario $user, Usuario $model): bool
    {
        return (int) $user->idRol === 1;
    }

    public function delete(Usuario $user, Usuario $model): bool
    {
        return (int) $user->idRol === 1 && $user->idUsuario !== $model->idUsuario;
    }

    public function deleteAny(Usuario $user): bool
    {
        return (int) $user->idRol === 1;
    }
}