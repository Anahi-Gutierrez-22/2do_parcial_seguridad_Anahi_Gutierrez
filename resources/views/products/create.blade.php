<x-app-layout>

    <div class="min-h-screen bg-pink-100 p-10">

        <div class="max-w-3xl mx-auto bg-white p-8 rounded-3xl shadow-2xl">

            <h1 class="text-4xl font-extrabold text-black mb-8">

                 Crear Producto

            </h1>

            <form>

                <div class="mb-5">

                    <label class="font-bold text-black">
                        Nombre Producto
                    </label>

                    <input
                        type="text"
                        class="w-full border rounded-xl p-3 mt-2">

                </div>

                <div class="mb-5">

                    <label class="font-bold text-black">
                        Stock
                    </label>

                    <input
                        type="number"
                        class="w-full border rounded-xl p-3 mt-2">

                </div>

                <button
                    class="bg-pink-500 hover:bg-pink-600 text-black font-bold px-6 py-3 rounded-2xl shadow-xl">

                    Guardar Producto

                </button>

            </form>

        </div>

    </div>

</x-app-layout>