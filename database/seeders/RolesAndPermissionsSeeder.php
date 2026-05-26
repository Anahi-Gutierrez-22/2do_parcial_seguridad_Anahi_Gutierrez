<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Limpiar caché
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        /*
        |--------------------------------------------------------------------------
        | PERMISOS WEB
        |--------------------------------------------------------------------------
        */

        $verProductosWeb = Permission::create([
            'name' => 'ver productos',
            'guard_name' => 'web'
        ]);

        $crearProductosWeb = Permission::create([
            'name' => 'crear productos',
            'guard_name' => 'web'
        ]);

        $editarProductosWeb = Permission::create([
            'name' => 'editar productos',
            'guard_name' => 'web'
        ]);

        $eliminarProductosWeb = Permission::create([
            'name' => 'eliminar productos',
            'guard_name' => 'web'
        ]);

        $registrarMovimientoWeb = Permission::create([
            'name' => 'registrar movimiento',
            'guard_name' => 'web'
        ]);

        $aprobarMovimientoWeb = Permission::create([
            'name' => 'aprobar movimiento',
            'guard_name' => 'web'
        ]);

        $gestionarRolesWeb = Permission::create([
            'name' => 'gestionar roles',
            'guard_name' => 'web'
        ]);

        /*
        |--------------------------------------------------------------------------
        | PERMISOS API
        |--------------------------------------------------------------------------
        */

        $verProductosApi = Permission::create([
            'name' => 'ver productos',
            'guard_name' => 'api'
        ]);

        $confirmarEntregaApi = Permission::create([
            'name' => 'confirmar entrega',
            'guard_name' => 'api'
        ]);

        /*
        |--------------------------------------------------------------------------
        | ROLES WEB
        |--------------------------------------------------------------------------
        */

        $admin = Role::create([
            'name' => 'admin',
            'guard_name' => 'web'
        ]);

        $supervisor = Role::create([
            'name' => 'supervisor',
            'guard_name' => 'web'
        ]);

        $almacenista = Role::create([
            'name' => 'almacenista',
            'guard_name' => 'web'
        ]);

        /*
        |--------------------------------------------------------------------------
        | ROL API
        |--------------------------------------------------------------------------
        */

        $repartidor = Role::create([
            'name' => 'repartidor',
            'guard_name' => 'api'
        ]);

        /*
        |--------------------------------------------------------------------------
        | ASIGNAR PERMISOS
        |--------------------------------------------------------------------------
        */

        // ADMIN
        $admin->givePermissionTo([
            $verProductosWeb,
            $crearProductosWeb,
            $editarProductosWeb,
            $eliminarProductosWeb,
            $registrarMovimientoWeb,
            $aprobarMovimientoWeb,
            $gestionarRolesWeb,
        ]);

        // SUPERVISOR
        $supervisor->givePermissionTo([
            $verProductosWeb,
            $editarProductosWeb,
            $registrarMovimientoWeb,
            $aprobarMovimientoWeb,
        ]);

        // ALMACENISTA
        $almacenista->givePermissionTo([
            $verProductosWeb,
            $registrarMovimientoWeb,
        ]);

        // REPARTIDOR API
        $repartidor->givePermissionTo([
            $verProductosApi,
            $confirmarEntregaApi,
        ]);
    }
}