<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cliente;

class ContaController extends Controller
{
    public function show()
    {
        $userId = session('usuario_id');
        if (!$userId) {
            return redirect()->route('login')->with('error', 'Faça login para acessar sua conta.');
        }

        $cliente = Cliente::findOrFail($userId);
        return view('perfil', compact('cliente'));
    }
        public function dados(Request $request)
    {
        $usuarioId = $request->session()->get('usuario_id');
        
        if (!$usuarioId) {
            return redirect()->route('login')->with('error', 'Você precisa estar logado!');
        }
        
        $cliente = Cliente::find($usuarioId);
        
        return view('dados', compact('cliente'));
    }
}