<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Favorito extends Model
{
    protected $table = 'tb_favoritos';
    protected $primaryKey = 'id_favorito';

    protected $fillable = [
        'id_cliente',
        'id_produto',
    ];

    public function produto()
    {
        return $this->belongsTo(Produto::class, 'id_produto', 'id_produto');
    }
}
