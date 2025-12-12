<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Carrinho extends Model
{
    use HasFactory;

    protected $table = 'tb_carrinho';
    protected $primaryKey = 'id_carrinho';
    public $timestamps = false; // porque você usa dt_adicionado no lugar de created_at

    protected $fillable = [
        'id_cliente',
        'id_produto',
        'vl_quantidade',
        'dt_adicionado', // adiciona essa se quiser salvar a data que foi inserido
    ];

    public function produto()
    {
        return $this->belongsTo(Produto::class, 'id_produto', 'id_produto');
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'id_cliente', 'id_cliente');
    }
}
