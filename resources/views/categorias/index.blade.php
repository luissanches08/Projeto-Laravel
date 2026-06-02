<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Categorias
        </h2>
    </x-slot>

    <div class="py-4 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <a href="{{ route('categorias.create') }}"
           class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
            Adicionar Categoria
        </a>
    </div>

    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">

            <table class="border text-white">
                <thead>
                    <tr>
                        <th class="border p-2 text-white">ID</th>
                        <th class="border p-2 text-white">Nome</th>
                        <th class="border p-2 text-white">Aplicação</th>
                        <th class="border p-2 text-white">Ações</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($categorias as $categoria)
                        <tr>
                            <td class="border p-2 text-white">
                                {{ $categoria->id }}
                            </td>

                            <td class="border p-2 text-white">
                                {{ $categoria->nome }}
                            </td>

                            <td class="border p-2 text-white">
                                {{ $categoria->aplicacao }}
                            </td>

                            <td class="border p-2">

                                <a href="{{ route('categorias.edit', $categoria->id) }}"
                                   class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded">
                                    Editar
                                </a>

                                <form action="{{ route('categorias.destroy', $categoria->id) }}"
                                      method="POST"
                                      style="display:inline;">
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded">
                                        Excluir
                                    </button>
                                </form>

                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>

        </div>
    </div>
</x-app-layout>