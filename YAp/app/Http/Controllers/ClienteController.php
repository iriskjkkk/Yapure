<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ClienteController extends Controller
{
    // Mostrar formulário de login
    public function showLoginForm()
    {
        return view('login');
    }

    // Mostrar formulário de cadastro
    public function showCadastroForm()
    {
        return view('cadastro');
    }

    // Dashboard / Perfil do usuário
    public function dashboard()
    {
        $user = auth()->user();
        $userId = $user->id_cliente;

        // Busca os últimos 5 pedidos do usuário
        $pedidos = DB::table('tb_pedido')
            ->leftJoin('tb_entrega', 'tb_pedido.id_pedido', '=', 'tb_entrega.id_pedido')
            ->where('tb_pedido.id_cliente', $userId)
            ->select(
                'tb_pedido.id_pedido',
                'tb_pedido.dt_pedido',
                'tb_pedido.vl_total',
                'tb_pedido.status_pagamento',
                'tb_entrega.cd_rastreamento'
            )
            ->orderBy('tb_pedido.dt_pedido', 'desc')
            ->limit(5)
            ->get();

        return view('usuario.dashboard', compact('pedidos'));
    }

    // Mostrar todas as compras do usuário
    public function compras()
    {
        $user = auth()->user();
        $userId = $user->id_cliente;

        $pedidos = DB::table('tb_pedido')
            ->leftJoin('tb_entrega', 'tb_pedido.id_pedido', '=', 'tb_entrega.id_pedido')
            ->where('tb_pedido.id_cliente', $userId)
            ->select(
                'tb_pedido.id_pedido',
                'tb_pedido.dt_pedido',
                'tb_pedido.vl_total',
                'tb_pedido.status_pagamento',
                'tb_entrega.cd_rastreamento'
            )
            ->orderBy('tb_pedido.dt_pedido', 'desc')
            ->get();

        return view('usuario.compras', compact('pedidos'));
    }
}
