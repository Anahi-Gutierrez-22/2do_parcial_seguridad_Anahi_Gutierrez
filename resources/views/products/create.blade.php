<x-app-layout>

    <x-slot name="header">

        <h2 class="font-bold text-3xl text-black">
            Crear Producto
        </h2>

    </x-slot>

    <div class="py-10 bg-pink-100 min-h-screen">

        <div class="max-w-5xl mx-auto">

            <div class="bg-white shadow-2xl rounded-3xl p-10 border border-pink-300">

                <h1 class="text-4xl font-extrabold text-black mb-8 text-center">
                    ➕ Nuevo Producto
                </h1>

                <form action="/products" method="POST">

                    @csrf

                    <div class="mb-6">

                        <label class="text-black font-bold text-lg">
                            Nombre Producto
                        </label>

                        <input
                            type="text"
                            name="name"
                            class="w-full mt-2 p-4 rounded-2xl border border-pink-300 shadow">

                    </div>

                    <div class="mb-8">

                        <label class="text-black font-bold text-lg">
                            Stock
                        </label>

                        <input
                            type="number"
                            name="stock"
                            class="w-full mt-2 p-4 rounded-2xl border border-pink-300 shadow">

                    </div>

                    <button
                        type="submit"
                        class="bg-pink-500 hover:bg-pink-600 text-black font-bold px-8 py-4 rounded-2xl shadow-lg transition duration-300">

                        Guardar Producto

                    </button>

                </form>

            </div>

        </div>

    </div>

</x-app-layout>