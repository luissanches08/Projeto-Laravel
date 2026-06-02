<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white">
            Novo Material
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('materiais.store') }}" method="POST">
                    @csrf

                    <input type="text" name="nome" placeholder="Nome" class="border rounded w-full p-2 mb-2" required>

                    <input type="text" name="fabricante" placeholder="Fabricante" class="border rounded w-full p-2 mb-2" required>

                    <input type="text" name="unidade_medida" placeholder="Unidade de Medida" class="border rounded w-full p-2 mb-2" required>

                    <input type="text" name="cor" placeholder="Cor" class="border rounded w-full p-2 mb-2" required>

                    <input type="text" name="textura" placeholder="Textura" class="border rounded w-full p-2 mb-2" required>

                    <input type="text" name="material_fabricacao" placeholder="Material de Fabricação" class="border rounded w-full p-2 mb-2" required>

                    <input type="number" step="0.01" name="peso" placeholder="Peso" class="border rounded w-full p-2 mb-2" required>

                    <input type="date" name="data_validade" class="border rounded w-full p-2 mb-2">

                    <input type="number" name="quantidade_estoque" placeholder="Quantidade em Estoque" class="border rounded w-full p-2 mb-2" required>

                    <input type="number" name="estoque_minimo" placeholder="Estoque Mínimo" class="border rounded w-full p-2 mb-2" required>

                    <select name="categorias_id" class="border rounded w-full p-2 mb-2" required>
                        <option value="">Selecione uma Categoria</option>

                        @foreach($categorias as $categoria)
                            <option value="{{ $categoria->id }}">
                                {{ $categoria->nome }}
                            </option>
                        @endforeach
                    </select>

                    <!-- IMAGEM -->
                    <input type="text"
                           name="imagem"
                           placeholder="URL da imagem"
                           class="border rounded w-full p-2 mb-2">

                    <!-- DESCRIÇÃO -->
                    <textarea name="descricao"
                              placeholder="Descrição do material"
                              class="border rounded w-full p-2 mb-2"></textarea>

                    <button type="submit"
                        class="bg-blue-500 text-white px-4 py-2 rounded">
                        Salvar Material
                    </button>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>