<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

use Spatie\Permission\PermissionRegistrar;

class RoleController extends Controller implements HasMiddleware
{

    /*
    |--------------------------------------------------------------------------
    | Middleware Laravel 13
    |--------------------------------------------------------------------------
    */

    public static function middleware(): array
    {
        return [

            new Middleware('auth'),

            new Middleware(
                'permission:gestionar roles,web'
            ),
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | LISTAR ROLES
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        return Role::where('guard_name', 'web')->get();
    }

    /*
    |--------------------------------------------------------------------------
    | CREAR ROL
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {

        $role = Role::create([
            'name' => $request->name,
            'guard_name' => 'web'
        ]);

        /*
        |--------------------------------------------------------------------------
        | Asignar permisos
        |--------------------------------------------------------------------------
        */

        $role->syncPermissions($request->permissions);

        /*
        |--------------------------------------------------------------------------
        | Limpiar cache
        |--------------------------------------------------------------------------
        */

        app()[PermissionRegistrar::class]
            ->forgetCachedPermissions();

        return "Rol creado";
    }

    /*
    |--------------------------------------------------------------------------
    | ACTUALIZAR
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, string $id)
    {

        $role = Role::findById($id);

        $role->syncPermissions($request->permissions);

        /*
        |--------------------------------------------------------------------------
        | Refrescar cache
        |--------------------------------------------------------------------------
        */

        app()[PermissionRegistrar::class]
            ->forgetCachedPermissions();

        return "Rol actualizado";
    }

    /*
    |--------------------------------------------------------------------------
    | ELIMINAR
    |--------------------------------------------------------------------------
    */

    public function destroy(string $id)
    {

        $role = Role::findById($id);

        /*
        |--------------------------------------------------------------------------
        | Proteger admin
        |--------------------------------------------------------------------------
        */

        if ($role->name == 'admin') {

            abort(403, 'No se puede eliminar admin');
        }

        $role->delete();

        /*
        |--------------------------------------------------------------------------
        | Limpiar cache
        |--------------------------------------------------------------------------
        */

        app()[PermissionRegistrar::class]
            ->forgetCachedPermissions();

        return "Rol eliminado";
    }
}