<x-app-layout>

    <div class="min-h-screen bg-pink-100 p-10">

        <div class="max-w-5xl mx-auto bg-white p-8 rounded-3xl shadow-2xl">

            <h1 class="text-4xl font-extrabold text-black bg-pink-300 px-10 py-4 rounded-2xl shadow-lg">

             Lista de Productos
        </h1>

            <table class="w-full border-collapse">

                <thead>

                    <tr class="bg-pink-400 text-black">

                        <th class="p-4">ID</th>
                        <th class="p-4">Nombre</th>
                        <th class="p-4">Stock</th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($productos as $producto)

                        <tr class="text-center border-b">

                            <td class="p-4">{{ $producto['id'] }}</td>

                            <td class="p-4">{{ $producto['nombre'] }}</td>

                            <td class="p-4">{{ $producto['stock'] }}</td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</x-app-layout>