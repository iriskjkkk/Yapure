<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdmPedido extends Model
{
    protected $table = 'adm_pedidos'; // nome da tabela
    protected $primaryKey = 'id_pedido'; // caso sua PK seja outra
    public $timestamps = false;

    protected $fillable = [
        'id_cliente',
        'valor',
        'status',
        'forma_pagamento',
        'codigo_pix',
        'created_at'
    ];
}
