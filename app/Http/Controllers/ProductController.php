<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class ProductController extends Controller implements HasMiddleware
{

    /*
    |--------------------------------------------------------------------------
    | Middleware Laravel 13
    |--------------------------------------------------------------------------
    | NO usamos $this->middleware()
    | Usamos atributos middleware modernos.
    |--------------------------------------------------------------------------
    */

    public static function middleware(): array
    {
        return [

            /*
            |--------------------------------------------------------------------------
            | Requiere login
            |--------------------------------------------------------------------------
            */

            new Middleware('auth'),

            /*
            |--------------------------------------------------------------------------
            | index y show
            | permiso: ver productos
            |--------------------------------------------------------------------------
            */

            new Middleware(
                'permission:ver productos',
                only: ['index', 'show']
            ),

            /*
            |--------------------------------------------------------------------------
            | store
            | permiso: crear productos
            |--------------------------------------------------------------------------
            */

            new Middleware(
                'permission:crear productos',
                only: ['store']
            ),

            /*
            |--------------------------------------------------------------------------
            | update
            | permiso: editar productos
            |--------------------------------------------------------------------------
            */

            new Middleware(
                'permission:editar productos',
                only: ['update']
            ),

            /*
            |--------------------------------------------------------------------------
            | destroy
            | permiso: eliminar productos
            |--------------------------------------------------------------------------
            */

            new Middleware(
                'permission:eliminar productos',
                only: ['destroy']
            ),

            /*
            |--------------------------------------------------------------------------
            | Ejemplo role_or_permission
            |--------------------------------------------------------------------------
            */

           new Middleware(
            'role_or_permission:admin|gestionar roles',
            only: ['create']
            ),
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $productos = [

        ['id' => 1, 'nombre' => 'Celular', 'stock' => 10],
        ['id' => 2, 'nombre' => 'Audiculares Inalambricos', 'stock' => 25],
        ['id' => 3, 'nombre' => 'Cargador Portatil', 'stock' => 15],
        ];

        return view('products.index', compact('productos'));
    }

    /*
    |--------------------------------------------------------------------------
    | SHOW
    |--------------------------------------------------------------------------
    */

    public function show(string $id)
    {
        return "Mostrar producto $id";
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        return view('products.create');
    }

    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        return "Producto creado";
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    */

    public function edit(string $id)
    {
        return view('products.edit', compact('id'));
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, string $id)
    {
        return "Producto actualizado";
    }

    /*
    |--------------------------------------------------------------------------
    | DESTROY
    |--------------------------------------------------------------------------
    */

    public function destroy(string $id)
    {
        return "Producto eliminado";
    }
}