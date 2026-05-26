<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API PRODUCTS
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->get('/products', function () {

    $user = auth()->user();

    /*
    |--------------------------------------------------------------------------
    | Verificar permiso API
    |--------------------------------------------------------------------------
    */

    if (!$user->hasPermissionTo('ver productos', 'api')) {

        abort(403, 'User does not have the right permissions.');
    }

    return response()->json([
        'message' => 'Lista de productos API',
    ]);
});

/*
|--------------------------------------------------------------------------
| CONFIRM DELIVERY
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->post('/deliveries/{id}/confirm', function ($id) {

    $user = auth()->user();

    /*
    |--------------------------------------------------------------------------
    | Verificar permiso API
    |--------------------------------------------------------------------------
    */

    if (!$user->hasPermissionTo('confirmar entrega', 'api')) {

        abort(403, 'User does not have the right permissions.');
    }

    return response()->json([
        'message' => "Entrega $id confirmada",
    ]);
});