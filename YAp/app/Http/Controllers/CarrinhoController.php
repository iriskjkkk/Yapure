<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Carrinho;
use App\Models\Produto;

class CarrinhoController extends Controller
{
    public function index()
    {
        $userId = session('usuario_id');
        if (!$userId) {
            return redirect()->route('login')->with('error', 'Faça login para acessar seu carrinho.');
        }

        $itens = Carrinho::with('produto')
            ->where('id_cliente', $userId)
            ->get()
            ->map(function ($item) {
                return [
                    'id_carrinho' => $item->id_carrinho,
                    'id_produto' => $item->produto->id_produto,
                    'nome' => $item->produto->nm_nome,
                    'quantidade' => $item->vl_quantidade,
                    'preco' => $item->produto->vl_preco,
                    'imagem_url' => $item->produto->imagem_url,
                ];
            });

        return view('carrinho', ['itens' => $itens]);
    }

    public function add(Request $request)
    {
        $request->validate([
            'produto_id' => 'required|exists:tb_produtos,id_produto',
            'quantidade' => 'required|integer|min:1',
        ]);

        $userId = session('usuario_id');
        if (!$userId) {
            return redirect()->route('login')->with('error', 'Faça login para adicionar produtos ao carrinho.');
        }

        $produto = Produto::findOrFail($request->produto_id);

        $itemExistente = Carrinho::where('id_cliente', $userId)
            ->where('id_produto', $produto->id_produto)
            ->first();

        if ($itemExistente) {
            $itemExistente->increment('vl_quantidade', $request->quantidade);
        } else {
            Carrinho::create([
                'id_cliente' => $userId,
                'id_produto' => $produto->id_produto,
                'vl_quantidade' => $request->quantidade,
            ]);
        }

        return redirect()->back()->with('success', 'Produto adicionado ao carrinho!');
    }

    public function update(Request $request)
    {
        $request->validate([
            'produto_id' => 'required|exists:tb_produtos,id_produto',
            'quantidade' => 'required|integer|min:1',
        ]);

        $userId = session('usuario_id');
        if (!$userId) {
            return redirect()->route('login')->with('error', 'Faça login para atualizar o carrinho.');
        }

        $item = Carrinho::where('id_cliente', $userId)
            ->where('id_produto', $request->produto_id)
            ->first();

        if (!$item) {
            return redirect()->back()->with('error', 'Produto não encontrado no carrinho.');
        }

        $item->update(['vl_quantidade' => $request->quantidade]);

        return redirect()->back()->with('success', 'Quantidade atualizada!');
    }

    public function remove($id)
    {
        $userId = session('usuario_id');
        if (!$userId) {
            return redirect()->route('login')->with('error', 'Faça login para remover produtos do carrinho.');
        }

        $item = Carrinho::where('id_cliente', $userId)
            ->where('id_produto', $id)
            ->first();

        if ($item) {
            $item->delete();
        }

        return redirect()->route('carrinho')->with('success', 'Produto removido do carrinho.');
    }

    public function clear()
    {
        $userId = session('usuario_id');

        Carrinho::where('id_cliente', $userId)->delete();

        return redirect()->route('carrinho')->with('success', 'Carrinho limpo com sucesso!');
    }
}
