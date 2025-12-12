<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Favorito;
use App\Models\Produto;

class FavoritoController extends Controller
{
    public function index()
    {
        $clienteId = session('usuario_id');

        if (!$clienteId) {
            return redirect('/login')->with('error', 'Faça login para ver seus favoritos.');
        }

        // Carrega produtos relacionados
        $favoritos = Favorito::where('id_cliente', $clienteId)
            ->with('produto')
            ->get();

        return view('favoritos', compact('favoritos'));
    }

    public function store($produto_id)
    {
        $clienteId = session('usuario_id');

        if (!$clienteId) {
            return redirect('/login')->with('error', 'Faça login para favoritar produtos.');
        }

        $existe = Favorito::where('id_cliente', $clienteId)
            ->where('id_produto', $produto_id)
            ->first();

        if ($existe) {
            return back()->with('success', 'Produto já está nos favoritos!');
        }

        Favorito::create([
            'id_cliente' => $clienteId,
            'id_produto' => $produto_id,
        ]);

        return back()->with('success', 'Produto adicionado aos favoritos!');
    }

    public function destroy($produto_id)
    {
        $clienteId = session('usuario_id');

        if (!$clienteId) {
            return redirect('/login');
        }

        Favorito::where('id_cliente', $clienteId)
            ->where('id_produto', $produto_id)
            ->delete();

        return back()->with('success', 'Produto removido dos favoritos!');
    }
}
