<x-app-layout>

    <div class="min-h-screen bg-pink-100 p-10">

        <div class="max-w-3xl mx-auto bg-white p-8 rounded-3xl shadow-2xl">

            <h1 class="text-4xl font-extrabold text-black mb-8">

                 Editar Producto {{ $id }}

            </h1>

            <form>

                <div class="mb-5">

                    <label class="font-bold text-black">
                        Nombre Producto
                    </label>

                    <input
                        type="text"
                        value="Laptop"
                        class="w-full border rounded-xl p-3 mt-2">

                </div>

                <div class="mb-5">

                    <label class="font-bold text-black">
                        Stock
                    </label>

                    <input
                        type="number"
                        value="10"
                        class="w-full border rounded-xl p-3 mt-2">

                </div>

                <button
                    class="bg-yellow-400 hover:bg-yellow-500 text-black font-bold px-6 py-3 rounded-2xl shadow-xl">

                    Actualizar Producto

                </button>

            </form>

        </div>

    </div>

</x-app-layout>