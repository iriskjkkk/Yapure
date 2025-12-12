<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Cliente extends Authenticatable
{
    use Notifiable;

    protected $table = 'tb_cliente';
    protected $primaryKey = 'id_cliente';
    public $timestamps = false;

    protected $fillable = [
        'nm_cliente',
        'nmr_cpf',
        'ds_email',
        'nmr_cel',
        'id_senha',
        'dt_cadastro',
    ];

    public function getAuthPassword()
    {
        return $this->id_senha;
    }
}
