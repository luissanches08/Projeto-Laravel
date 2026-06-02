<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white">
            Materiais
        </h2>
    </x-slot>

    <div class="py-4 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <a href="{{ route('materiais.create') }}"
           class="bg-blue-500 text-white px-4 py-2 rounded">
            Adicionar Material
        </a>
    </div>

    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6 overflow-x-auto">

            <table class="border text-white w-full">
                <thead>
                    <tr>
                        <th class="border p-2">ID</th>
                        <th class="border p-2">Imagem</th>
                        <th class="border p-2">Nome</th>
                        <th class="border p-2">Descrição</th>
                        <th class="border p-2">Fabricante</th>
                        <th class="border p-2">Unidade</th>
                        <th class="border p-2">Cor</th>
                        <th class="border p-2">Textura</th>
                        <th class="border p-2">Material</th>
                        <th class="border p-2">Peso</th>
                        <th class="border p-2">Validade</th>
                        <th class="border p-2">Qtd Estoque</th>
                        <th class="border p-2">Estoque Mínimo</th>
                        <th class="border p-2">Categoria</th>
                        <th class="border p-2">Ações</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($materiais as $material)
                        <tr>
                            <td class="border p-2">{{ $material->id }}</td>

                            <!-- IMAGEM -->
                            <td class="border p-2">
                                @if($material->imagem)
                                    <img src="{{ $material->imagem }}" width="80">
                                @else
                                    Sem imagem
                                @endif
                            </td>

                            <td class="border p-2">{{ $material->nome }}</td>

                            <!-- DESCRIÇÃO -->
                            <td class="border p-2">
                                {{ $material->descricao }}
                            </td>

                            <td class="border p-2">{{ $material->fabricante }}</td>
                            <td class="border p-2">{{ $material->unidade_medida }}</td>
                            <td class="border p-2">{{ $material->cor }}</td>
                            <td class="border p-2">{{ $material->textura }}</td>
                            <td class="border p-2">{{ $material->material_fabricacao }}</td>
                            <td class="border p-2">{{ $material->peso }}</td>
                            <td class="border p-2">{{ $material->data_validade }}</td>
                            <td class="border p-2">{{ $material->quantidade_estoque }}</td>
                            <td class="border p-2">{{ $material->estoque_minimo }}</td>

                            <td class="border p-2">
                                {{ $material->categorias_id }}
                            </td>

                            <!-- AÇÕES -->
                            <td class="border p-2">

                                <!-- EDITAR -->
                                <a href="{{ route('materiais.edit', ['material' => $material->id]) }}"
                                   class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">
                                    Editar
                                </a>

                                <!-- EXCLUIR -->
                                <form action="{{ route('materiais.destroy', ['material' => $material->id]) }}"
                                      method="POST"
                                      style="display:inline;">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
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