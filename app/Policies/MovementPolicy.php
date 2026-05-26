<?php

namespace App\Policies;

use App\Models\Movement;
use App\Models\User;

class MovementPolicy
{

    /*
    |--------------------------------------------------------------------------
    | Aprobar movimiento
    |--------------------------------------------------------------------------
    */

    public function approve(User $user): bool
    {
        return $user->can('aprobar movimiento');
    }

    /*
    |--------------------------------------------------------------------------
    | Registrar movimiento
    |--------------------------------------------------------------------------
    */

    public function register(User $user, Movement $movement): bool
    {

        /*
        |--------------------------------------------------------------------------
        | El almacenista SOLO puede registrar
        | movimientos de su almacén
        |--------------------------------------------------------------------------
        */

        return $user->can('registrar movimiento')
    && isset($user->warehouse_id)
    && $user->warehouse_id == $movement->warehouse_id;
    }
}