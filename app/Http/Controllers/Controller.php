<?php

namespace App\Http\Controllers;

abstract class Controller
{
    public function index()
{
    $categorias = Categoria::all();
    
    return view('categorias.index', compact('categorias'));
}
}
