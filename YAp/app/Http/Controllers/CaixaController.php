<?php

namespace App\Http\Controllers;

use App\Models\Carrinho;
use Illuminate\Http\Request;

class CaixaController extends Controller
{
    public function caixa(Request $request)
    {
        $clienteId = session('usuario_id');

        if (!$clienteId) {
            return redirect()->route('login')->with('error', 'Faça login para acessar o caixa.');
        }

        $carrinho = Carrinho::where('id_cliente', $clienteId)
            ->with('produto')
            ->get();

        $fretes = [
            'PAC' => ['valor' => 19.90, 'prazo' => 8],
            'SEDEX' => ['valor' => 34.90, 'prazo' => 2],
        ];

        return view('caixa', compact('carrinho', 'fretes'));
    }


    public function calcularFrete(Request $request)
    {
        $clienteId = session('usuario_id');

        if (!$clienteId) {
            return redirect()->route('login')->with('error', 'Faça login para acessar o caixa.');
        }

        $freteEscolhido = $request->frete_tipo;

        $fretes = [
            'PAC' => ['valor' => 19.90, 'prazo' => 8],
            'SEDEX' => ['valor' => 34.90, 'prazo' => 2],
        ];

        if (!isset($fretes[$freteEscolhido])) {
            return back()->with('error', 'Frete inválido.');
        }

        $freteValor = $fretes[$freteEscolhido]['valor'];

        $carrinho = Carrinho::where('id_cliente', $clienteId)
            ->with('produto')
            ->get();

        // SOMA DOS PRODUTOS
        $totalProdutos = 0;
        foreach ($carrinho as $item) {
            $totalProdutos += $item->vl_quantidade * $item->produto->vl_preco;
        }

        // TOTAL FINAL
        $totalFinal = $totalProdutos + $freteValor;

        return view('caixa', compact(
            'carrinho',
            'fretes',
            'freteEscolhido',
            'freteValor',
            'totalProdutos',
            'totalFinal'
        ));
    }

    public function simularCompra(Request $request)
    {
        $userId = session('usuario_id');

        if (!$userId) {
            return redirect()->route('login')
                ->with('error', 'Faça login para simular compra.');
        }

        // Carrega itens do carrinho
        $carrinho = Carrinho::with('produto')
            ->where('id_cliente', $userId)
            ->get();

        if ($carrinho->isEmpty()) {
            return redirect()->back()->with('error', 'Seu carrinho está vazio.');
        }

        // Puxa histórico atual (se existir)
        $historico = session()->get('historico_compras', []);

        foreach ($carrinho as $item) {
            $historico[] = [
                'produto_id' => $item->id_produto,
                'nome'       => $item->produto->nm_nome ?? 'Produto Desconhecido',
                'preco'      => $item->produto->vl_preco ?? 0,
                'quantidade' => $item->vl_quantidade ?? 1,
                'data'       => now()->format('d/m/Y H:i'),
            ];
        }

        // Salva histórico atualizado
        session()->put('historico_compras', $historico);

        // ← Descomente se quiser limpar o carrinho após compra
        // Carrinho::where('id_cliente', $userId)->delete();

        return redirect()->route('historico')
            ->with('success', 'Compra simulada com sucesso!');
    }

    public function salvarHistoricoPix(Request $request)
{
    $userId = session('usuario_id');

    if (!$userId) {
        return redirect()->route('login')->with('error', 'Faça login para continuar.');
    }

    $carrinho = \App\Models\Carrinho::with('produto')
        ->where('id_cliente', $userId)
        ->get();

    if ($carrinho->isEmpty()) {
        return redirect()->back()->with('error', 'Seu carrinho está vazio.');
    }

    $historico = session()->get('historico_compras', []);

    foreach ($carrinho as $item) {
        $historico[] = [
            'produto_id' => $item->id_produto,
            'nome'       => $item->produto->nm_nome ?? 'Produto Desconhecido',
            'preco'      => $item->produto->vl_preco ?? 0,
            'quantidade' => $item->vl_quantidade ?? 1,
            'data'       => now()->format('d/m/Y H:i'),
        ];
    }

    // SALVA
    session()->put('historico_compras', $historico);

    // Limpar carrinho se quiser:
    // \App\Models\Carrinho::where('id_cliente', $userId)->delete();

    return response()->json(['success' => true]);
}

public function salvarHistorico(Request $request)
{
    $userId = session('usuario_id');

    if (!$userId) {
        return response()->json(['error' => 'Usuário não logado'], 401);
    }

    // Pega o carrinho
    $carrinho = \App\Models\Carrinho::with('produto')
        ->where('id_cliente', $userId)
        ->get();

    if ($carrinho->isEmpty()) {
        return response()->json(['error' => 'Carrinho vazio'], 400);
    }

    // Carrega histórico já existente
    $historico = session()->get('historico_compras', []);

    foreach ($carrinho as $item) {
        $historico[] = [
            'produto_id' => $item->id_produto,
            'nome'       => $item->produto->nm_nome ?? 'Produto',
            'preco'      => $item->produto->vl_preco ?? 0,
            'quantidade' => $item->vl_quantidade,
            'data'       => now()->format('d/m/Y H:i'),
        ];
    }

    // Salva no session
    session()->put('historico_compras', $historico);

    return response()->json(['success' => true]);
}




    
}
