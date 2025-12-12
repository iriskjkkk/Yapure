<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produto extends Model
{
    use HasFactory;

    protected $table = 'tb_produtos';
    protected $primaryKey = 'id_produto';
    public $timestamps = false;

    protected $fillable = [
        'nm_nome',
        'ds_descricao_produto',
        'vl_preco',
        'vl_peso_kg',
        'id_categoria',
        'id_marca',
        'ds_status',
        'imagem_url',
    ];

    // Relação com Categoria
    public function categoria()
{
    return $this->belongsTo(Categoria::class, 'id_categoria', 'id_categoria');
}


    // Relação com Marca
    public function marca()
{
    return $this->belongsTo(Marca::class, 'id_marca', 'id_marca');
}


    // Relação inversa com Pedido
    public function pedidos()
    {
        return $this->belongsToMany(Pedido::class, 'tb_itens_pedido', 'id_produto', 'id_pedido');
    }

    // Accessor para gerar URL completa da imagem
    public function getImagemUrlAttribute($value)
    {
        if ($value) {
            return asset('storage/' . $value); // retorna a URL correta
        }
        return asset('images/default.png'); // imagem padrão caso não haja
    }
}
