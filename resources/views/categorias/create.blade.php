<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Nova Categoria
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('categorias.store') }}" method="POST">
                    @csrf

                    <div>
                        <label for="nome" class="text-white">
                            Nome da Categoria
                        </label>

                        <input
                            type="text"
                            name="nome"
                            id="nome"
                            class="border rounded w-full p-2 mt-1"
                            required
                        >
                    </div>

                    <div class="mt-4">
                        <label for="aplicacao" class="text-white">
                            Aplicação
                        </label>

                        <input
                            type="text"
                            name="aplicacao"
                            id="aplicacao"
                            class="border rounded w-full p-2 mt-1"
                            required
                        >
                    </div>

                    <button
                        type="submit"
                        class="mt-4 bg-blue-500 text-white px-4 py-2 rounded"
                    >
                        Salvar
                    </button>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>