<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdmPedidoController extends Controller
{
    public function index()
    {
        // Pega todos os pedidos com informações do cliente
        $pedidos = DB::table('tb_pedido as p')
            ->join('tb_cliente as c', 'p.id_cliente', '=', 'c.id_cliente')
            ->select('p.*', 'c.nm_cliente', 'c.ds_email')
            ->get();

        return view('adm.pedidos', compact('pedidos'));
    }

    public function confirmarPagamento($id)
    {
        // Atualiza o status do pedido e do pagamento (simulação)
        DB::table('tb_pedido')
            ->where('id_pedido', $id)
            ->update([
                'status_pedido' => 'P', // P = pago
                'status_pagamento' => 'Q', // Q = quitado
                'id_pagamento_mp' => 'SIMULACAO' // Pode colocar o id real depois
            ]);

        return redirect()->route('adm.pedidos')->with('success', 'Pagamento confirmado!');
    }
}
