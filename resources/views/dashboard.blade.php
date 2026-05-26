<x-app-layout>

    <x-slot name="header">

        <h2 class="font-bold text-3xl text-black">
            Dashboard RBAC
        </h2>

    </x-slot>

    <div class="py-10 bg-pink-100 min-h-screen">

        <div class="max-w-6xl mx-auto">

            <div class="bg-white shadow-2xl rounded-3xl p-10 border border-pink-300">

                <h1 class="text-4xl font-extrabold text-black mb-3">
                    Bienvenido {{ auth()->user()->name }}
                </h1>

                <p class="text-lg text-black mb-2">
                    Sistema de Inventario AlmaTrack S.R.L.
                </p>

                <p class="text-black font-bold mb-8">
                    Rol:
                    {{ auth()->user()->getRoleNames()->first() }}
                </p>

                {{-- BOTONES PERMISOS --}}

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">

                    {{-- VER PRODUCTOS --}}
                    @can('ver productos')

                        <a href="/products"
                           class="bg-blue-400 hover:bg-blue-500 text-black font-bold p-5 rounded-2xl shadow-xl transition">

                            📦 Ver Productos

                        </a>

                    @endcan


                    {{-- CREAR PRODUCTOS --}}
                    @can('crear productos')

                        <a href="/products/create"
                           class="bg-pink-500 hover:bg-pink-600 text-black font-bold p-5 rounded-2xl shadow-xl transition">

                            ➕ Crear Productos

                        </a>

                    @endcan


                    {{-- EDITAR PRODUCTOS --}}
                    @can('editar productos')

                        <a href="/products/1/edit"
                           class="bg-yellow-400 hover:bg-yellow-500 text-black font-bold p-5 rounded-2xl shadow-xl transition">

                            ✏️ Editar Productos

                        </a>

                    @endcan


                    {{-- ELIMINAR PRODUCTOS --}}
                    @can('eliminar productos')

                        <form action="/products/1" method="POST">

                            @csrf
                            @method('DELETE')

                            <button
                                class="w-full bg-red-400 hover:bg-red-500 text-black font-bold p-5 rounded-2xl shadow-xl transition">

                                🗑️ Eliminar Productos

                            </button>

                        </form>

                    @endcan


                    {{-- REGISTRAR MOVIMIENTO --}}
                    @can('registrar movimiento')

                    <form action="/movements/register" method="POST">
                        @csrf
                    <button
                    type="submit"
                    class="w-full bg-purple-400 hover:bg-purple-500 text-black font-bold p-5 rounded-2xl shadow-xl transition">

                    📥 Registrar Movimiento

                </button>
            </form>
            @endcan


                    {{-- APROBAR MOVIMIENTO --}}
                    @can('aprobar movimiento')
                    <form action="/movements/approve" method="POST">

                       @csrf
                        
                       <button
                       type="submit"
                       class="w-full bg-green-400 hover:bg-green-500 text-black font-bold p-5 rounded-2xl shadow-xl transition">

                       ✅ Aprobar Movimiento

                    </button>
                </form>
                @endcan


                    {{-- GESTIONAR ROLES --}}
                    @can('gestionar roles')

                        <a href="/roles"
                           class="bg-orange-400 hover:bg-orange-500 text-black font-bold p-5 rounded-2xl shadow-xl transition">

                            👥 Gestionar Roles

                        </a>

                    @endcan

                </div>


                {{-- PANEL ADMIN --}}
                @role('admin')

                    <div class="mt-10 bg-yellow-200 border-l-8 border-yellow-500 p-6 rounded-2xl shadow">

                        <h2 class="text-2xl font-extrabold text-black mb-2">

                            👑 Panel Administrador

                        </h2>

                        <p class="text-black text-lg">

                            Acceso total al sistema y gestión de roles.

                        </p>

                    </div>

                @endrole


                {{-- PANEL SUPERVISOR --}}
                @role('supervisor')

                    <div class="mt-10 bg-blue-200 border-l-8 border-blue-500 p-6 rounded-2xl shadow">

                        <h2 class="text-2xl font-extrabold text-black mb-2">

                            🧑‍💼 Panel Supervisor

                        </h2>

                        <p class="text-black text-lg">

                            Puede aprobar movimientos y editar productos.

                        </p>

                    </div>

                @endrole


                {{-- PANEL ALMACENISTA --}}
                @role('almacenista')

                    <div class="mt-10 bg-purple-200 border-l-8 border-purple-500 p-6 rounded-2xl shadow">

                        <h2 class="text-2xl font-extrabold text-black mb-2">

                            📦 Panel Almacenista

                        </h2>

                        <p class="text-black text-lg">

                            Puede registrar movimientos de su almacén.

                        </p>

                    </div>

                @endrole

            </div>

        </div>

    </div>

</x-app-layout>