<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cliente;

class CadastroController extends Controller
{
    public function index()
    {
        return view('cadastro'); // abre resources/views/cadastro.blade.php
    }

    public function store(Request $request)
    {
        // validação
        $request->validate([
            'nome' => 'required|string|max:255',
            'cpf' => 'required|string|max:14|unique:tb_cliente,nmr_cpf',
            'email' => 'required|email|unique:tb_cliente,ds_email',
            'contato' => [
                'nullable', // se quiser deixar opcional, troque para 'required' se for obrigatório
                'regex:/^\(?\d{2}\)?\s?\d{4,5}-?\d{4}$/',
                'unique:tb_cliente,nmr_cel'
            ],
            'senha' => 'required|string|min:6|confirmed'
        ]);

        // cria cliente
        Cliente::create([
     'nm_cliente' => $request->nome,
     'nmr_cpf' => $request->cpf,
     'ds_email' => $request->email,
     'nmr_cel' => $request->contato ?? null, // garante valor mesmo se não vier
     'id_senha' => bcrypt($request->senha),
     'dt_cadastro' => now() ]);

     // Logar automaticamente após cadastro:
     $cliente = Cliente::where('ds_email', $request->email)->first();
     session()->put('usuario_id', $cliente->id_cliente);
     session()->put('usuario_nome', $cliente->nm_cliente);

     return redirect()->route('produtos.index')->with('success', 'Cadastro realizado com sucesso!');

    }

    public function verificarEmailReal(Request $request)
{
    $email = $request->email;

    $apiKey = 'live_074f0867ae4d384ce27332e3f1ce65fe9b5a1b2a47d6ef419f0a01a1a50ccf71'; // coloque a sua aqui

    $url = "https://api.kickbox.com/v2/verify?email={$email}&apikey={$apiKey}";

    $response = file_get_contents($url);
    $data = json_decode($response);

    return response()->json([
        'result' => $data->result, 
        'reason' => $data->reason
    ]);
}

public function verificarCPF(Request $request)
{
    $cpf = preg_replace('/\D/', '', $request->cpf);

    // CPF inválido (estrutura)
    if (!$this->cpfValido($cpf)) {
        return response()->json(['valid' => false, 'exists' => false]);
    }

    // CPF já cadastrado?
    $existe = \DB::table('usuarios')->where('cpf', $cpf)->exists();

    return response()->json([
        'valid'  => true,
        'exists' => $existe
    ]);
}

private function cpfValido($cpf)
{
    // Tamanho errado
    if (strlen($cpf) != 11) return false;

    // Sequências inválidas
    if (preg_match('/^(\d)\1{10}$/', $cpf)) return false;

    // Dígito 1
    for ($t = 9; $t < 11; $t++) {
        $soma = 0;
        for ($i = 0; $i < $t; $i++) {
            $soma += $cpf[$i] * (($t + 1) - $i);
        }
        $resto = ($soma * 10) % 11;
        if ($resto == 10) $resto = 0;
        if ($cpf[$t] != $resto) return false;
    }

    return true;
}

    

}
