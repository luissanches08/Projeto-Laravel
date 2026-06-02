<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white">
            Editar Categoria
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto">
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('categorias.update', $categoria->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="text-white">
                            Nome da Categoria
                        </label>

                        <input
                            type="text"
                            name="nome"
                            value="{{ $categoria->nome }}"
                            class="border rounded w-full p-2 mt-1"
                            required
                        >
                    </div>

                    <div class="mt-4">
                        <label class="text-white">
                            Aplicação
                        </label>

                        <input
                            type="text"
                            name="aplicacao"
                            value="{{ $categoria->aplicacao }}"
                            class="border rounded w-full p-2 mt-1"
                            required
                        >
                    </div>

                    <button
                        type="submit"
                        class="mt-4 bg-green-500 text-white px-4 py-2 rounded">
                        Salvar Alterações
                    </button>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>