<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use App\Models\Categoria;
use App\Models\Marca;
use Illuminate\Http\Request;

class ProdutoController extends Controller
{
    // ======================================
    //  LISTAR PRODUTOS + FILTROS
    // ======================================
    public function index(Request $request)
    {
        $query = Produto::query();

        // 🔎 FILTRO: busca por nome/descrição
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nm_nome', 'like', "%{$search}%")
                  ->orWhere('ds_descricao_produto', 'like', "%{$search}%");
            });
        }

        // 🔎 FILTRO: categoria
        if ($request->filled('id_categoria')) {
            $query->where('id_categoria', $request->id_categoria);
        }

        // 🔎 FILTRO: marca
        if ($request->filled('id_marca')) {
            $query->where('id_marca', $request->id_marca);
        }

        // 🔎 FILTRO: faixa de preço
        if ($request->filled('preco_min')) {
            $query->where('vl_preco', '>=', $request->preco_min);
        }

        if ($request->filled('preco_max')) {
            $query->where('vl_preco', '<=', $request->preco_max);
        }

        $produtos    = $query->get();
        $categorias  = Categoria::all();
        $marcas      = Marca::all();

        return view('produtos.index', compact(
            'produtos',
            'categorias',
            'marcas'
        ));
    }



    // ======================================
    // FORMULÁRIO CRIAR / EDITAR
    // ======================================
    public function create(Request $request)
    {
        $produtoEdicao = null;

        if ($request->has('id_edit')) {
            $produtoEdicao = Produto::find($request->id_edit);
        }

        $categorias = Categoria::all();
        $marcas = Marca::all();
        $produtos = Produto::all();

        return view('produtos.criar', compact(
            'categorias',
            'marcas',
            'produtos',
            'produtoEdicao'
        ));
    }


    // ======================================
    // SALVAR NOVO PRODUTO
    // ======================================
    public function store(Request $request)
    {
        $request->validate([
            'nm_nome' => 'required',
            'ds_descricao_produto' => 'nullable',
            'vl_preco' => 'required|numeric',
            'vl_peso_kg' => 'required|numeric',
            'id_categoria' => 'required|exists:tb_categoria,id_categoria',
            'id_marca' => 'nullable|exists:tb_marcas,id_marca',
            'imagem' => 'required|image|max:2048',
        ]);

        $imagemPath = null;

        if ($request->hasFile('imagem')) {
            $imagemPath = $request->file('imagem')->store('produtos', 'public');
        }

        Produto::create([
            'nm_nome' => $request->nm_nome,
            'ds_descricao_produto' => $request->ds_descricao_produto,
            'vl_preco' => $request->vl_preco,
            'vl_peso_kg' => $request->vl_peso_kg,
            'id_categoria' => $request->id_categoria,
            'id_marca' => $request->id_marca,
            'ds_status' => 'A',
            'imagem_url' => $imagemPath
        ]);

        return redirect()->route('produtos.create')->with('success', 'Produto criado com sucesso!');
    }


    // ======================================
    // ATUALIZAR PRODUTO
    // ======================================
    public function update(Request $request, Produto $produto)
    {
        $request->validate([
            'nm_nome' => 'required',
            'ds_descricao_produto' => 'nullable',
            'vl_preco' => 'required|numeric',
            'vl_peso_kg' => 'required|numeric',
            'id_categoria' => 'required|exists:tb_categoria,id_categoria',
            'id_marca' => 'nullable|exists:tb_marcas,id_marca',
            'imagem' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('imagem')) {
            $imagemPath = $request->file('imagem')->store('produtos', 'public');
            $produto->imagem_url = $imagemPath;
        }

        $produto->update([
            'nm_nome' => $request->nm_nome,
            'ds_descricao_produto' => $request->ds_descricao_produto,
            'vl_preco' => $request->vl_preco,
            'vl_peso_kg' => $request->vl_peso_kg,
            'id_categoria' => $request->id_categoria,
            'id_marca' => $request->id_marca,
        ]);

        return redirect()->route('produtos.create')->with('success', 'Produto atualizado com sucesso!');
    }


    // ======================================
    // EXCLUIR PRODUTO
    // ======================================
    public function destroy(Produto $produto)
    {
        try {
            $produto->delete();
            return redirect()->route('produtos.create')->with('success', 'Produto excluído!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->route('produtos.create')
                ->with('error', 'Este produto não pode ser excluído pois está vinculado a um pedido.');
        }
    }


    // ======================================
    // EXIBIR DETALHES DO PRODUTO
    // ======================================
    public function show(Produto $produto)
    {
        return view('produto', compact('produto'));
    }
}
