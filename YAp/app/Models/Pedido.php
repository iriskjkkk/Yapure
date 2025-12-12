<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    use HasFactory;

    protected $table = 'tb_pedido';
    protected $primaryKey = 'id_pedido';
    public $timestamps = false;

    // RELACIONAMENTOS
    // Um Pedido PERTENCE A um Cliente (Belongs To)
    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'id_cliente');
    }

    // Um Pedido PERTENCE A MUITOS Produtos (Many-to-Many)
    public function produtos()
    {
        return $this->belongsToMany(
            Produto::class,      // O Model relacionado
            'tb_itens_pedido',   // A tabela "pivot" ou intermediária
            'id_pedido',         // A chave estrangeira deste model na tabela pivot
            'id_produto'         // A chave estrangeira do outro model na tabela pivot
        )->withPivot('vl_quantidade', 'vl_preco_unitario'); // Pega os dados extras da tabela pivot
    }
}
