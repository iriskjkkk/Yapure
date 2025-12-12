<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Endereco extends Model
{
    use HasFactory;

    protected $table = 'tb_endereco';
    protected $primaryKey = 'id_endereco';
    public $timestamps = false;

    // Campos que podem ser preenchidos em massa via create() ou update()
    protected $fillable = [
        'id_cliente',
        'nm_logradouro',
        'id_numero',
        'ds_complemento',
        'nm_bairro',
        'nm_cidade',
        'nm_estado',
        'nmr_cep',
    ];

    // Relacionamento com cliente
    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'id_cliente');
    }
}
