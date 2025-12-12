<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ReclameController extends Controller
{
    public function index()
    {
        return view('reclame');
    }

    public function enviar(Request $request)
    {
        $request->validate([
            'mensagem' => 'required|string|min:10',
        ]);

        $usuario = auth()->user();

        $nome = $usuario->nm_cliente ?? 'Iris Alves';
        $email = $usuario->ds_email ?? 'irisalves@gmail.com' ;

        $conteudo = "Nova reclamação recebida:\n\n" .
                    "Nome: {$nome}\n" .
                    "Email: {$email}\n\n" .
                    "Mensagem:\n{$request->mensagem}\n";

        Mail::raw($conteudo, function ($msg) {
            $msg->to('malorga2020@gmail.com')
                ->subject('Nova Reclamação - Yapure');
        });

        return back()->with('success', 'Sua mensagem foi enviada com sucesso! Entraremos em contato em breve.');
    }
}