<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    protected $table = 'tb_categoria'; // nome real da tabela
    protected $primaryKey = 'id_categoria'; // chave primária
    public $timestamps = false; // se sua tabela não tem created_at / updated_at
}
