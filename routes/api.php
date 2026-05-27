<?php

use Illuminate\Support\Facades\Route;

use App\Models\Product;

/*
|--------------------------------------------------------------------------
| API PRODUCTS
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->get('/products', function () {

    $user = auth()->user();

    /*
    |--------------------------------------------------------------------------
    | Verificar permiso API MANUALMENTE
    |--------------------------------------------------------------------------
    */

    if (!$user->hasPermissionTo('ver productos', 'api')) {

        abort(403, 'User does not have the right permissions.');
    }

    return Product::all();

});

/*
|--------------------------------------------------------------------------
| CONFIRM DELIVERY
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->post('/deliveries/{id}/confirm', function ($id) {

    $user = auth()->user();

    if (!$user->hasPermissionTo('confirmar entrega', 'api')) {

        abort(403, 'User does not have the right permissions.');
    }

    return response()->json([

        'message' => "Entrega $id confirmada"

    ]);

});