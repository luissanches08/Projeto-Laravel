<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    protected $table = 'materiais';

    protected $fillable = [
        'nome',
        'fabricante',
        'unidade_medida',
        'cor',
        'textura',
        'material_fabricacao',
        'peso',
        'data_validade',
        'quantidade_estoque',
        'estoque_minimo',
        'categorias_id',
        'imagem',
        'descricao'
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'categorias_id');
    }
}