<form action="{{ route('materiais.update', ['material' => $material->id]) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Nome</label>
    <input type="text" name="nome" value="{{ $material->nome }}">

    <label>Fabricante</label>
    <input type="text" name="fabricante" value="{{ $material->fabricante }}">

    <label>Unidade de Medida</label>
    <input type="text" name="unidade_medida" value="{{ $material->unidade_medida }}">

    <button type="submit">Atualizar</button>
</form>