<x-app-layout>

    <x-slot name="header">

        <h2 class="font-bold text-3xl text-black">
            Productos
        </h2>

    </x-slot>

    <div class="py-10 bg-pink-100 min-h-screen">

        <div class="max-w-6xl mx-auto">

            <div class="bg-white overflow-hidden shadow-2xl sm:rounded-3xl p-10 border border-pink-300">

                <h1 class="text-4xl font-extrabold text-black mb-8 text-center">
                    📦 Lista de Productos
                </h1>

                @can('crear productos')

                    <div class="mb-6">

                        <a href="/products/create"
                           class="bg-pink-500 hover:bg-pink-600 text-black font-bold px-6 py-3 rounded-2xl shadow-lg">

                            Crear Producto

                        </a>

                    </div>

                @endcan

                <table class="w-full">

                    <thead>

                        <tr class="bg-pink-300 text-black">

                            <th class="p-4">ID</th>
                            <th class="p-4">Nombre</th>
                            <th class="p-4">Stock</th>
                            <th class="p-4">Acciones</th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($productos as $producto)

                            <tr class="text-center border-b">

                                <td class="p-4">
                                    {{ $producto->id }}
                                </td>

                                <td class="p-4">
                                    {{ $producto->name }}
                                </td>

                                <td class="p-4">
                                    {{ $producto->stock }}
                                </td>

                                <td class="p-4">

                                    <div class="flex justify-center gap-3">

                                        @can('editar productos')

                                            <a href="/products/{{ $producto->id }}/edit"
                                               class="bg-yellow-400 hover:bg-yellow-500 text-black font-bold px-4 py-2 rounded-xl shadow">

                                                Editar

                                            </a>

                                        @endcan

                                        @can('eliminar productos')

                                            <form action="/products/{{ $producto->id }}" method="POST">

                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    class="bg-red-400 hover:bg-red-500 text-black font-bold px-4 py-2 rounded-xl shadow">

                                                    Eliminar

                                                </button>

                                            </form>

                                        @endcan

                                    </div>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</x-app-layout>