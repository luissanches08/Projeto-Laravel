<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\Categoria;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $materiais = Material::all();

        return view('materiais.index', compact('materiais'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categorias = Categoria::all();

        return view('materiais.create', compact('categorias'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Material::create([
            'nome' => $request->nome,
            'fabricante' => $request->fabricante,
            'unidade_medida' => $request->unidade_medida,
            'cor' => $request->cor,
            'textura' => $request->textura,
            'material_fabricacao' => $request->material_fabricacao,
            'peso' => $request->peso,
            'data_validade' => $request->data_validade,
            'quantidade_estoque' => $request->quantidade_estoque,
            'estoque_minimo' => $request->estoque_minimo,
            'categorias_id' => $request->categorias_id,

            // 👇 NOVOS CAMPOS
            'imagem' => $request->imagem,
            'descricao' => $request->descricao,
        ]);

        return redirect()->route('materiais.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Material $material)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
  public function edit(Material $material)
{
    return view('materiais.edit', compact('material'));
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Material $material)
{
    $material->update($request->all());

    return redirect()->route('materiais.index');
}

    /**
     * Remove the specified resource from storage.
     */
public function destroy($id)
{
    $material = Material::findOrFail($id);
    $material->delete();

    return redirect()->route('materiais.index');
}
}