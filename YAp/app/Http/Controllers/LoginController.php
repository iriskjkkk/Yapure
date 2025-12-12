<?php

namespace App\Http\Controllers;

use App\Models\Cliente; // Permite usar nosso modelo para falar com o banco
use App\Models\Endereco; // ✅ ADICIONE ESTA LINHA
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash; // Essencial para verificar senhas criptografadas

class LoginController extends Controller
{

    
    /**
     * Método para MOSTRAR a página de login.
     * É chamado pela rota GET /login.
     */
    public function index()
    {
        // Apenas retorna o arquivo da view para ser exibido
        return view('login');
    }
    

    /**
     * Método para PROCESSAR os dados do formulário de login.
     * É chamado pela rota POST /login.
     */
    public function authenticate(Request $request)
    {
        // 1. VALIDAÇÃO: Garante que os campos foram preenchidos corretamente
        $request->validate([
            'email' => 'required|email',
            'senha' => 'required',
        ]);

        // 2. BUSCA NO BANCO: Encontra o cliente pelo email usando Eloquent (muito mais limpo!)
        $cliente = Cliente::where('ds_email', $request->email)->first();

        // 3. VERIFICAÇÃO: Checa se o cliente foi encontrado E se a senha digitada
        //    bate com a senha criptografada no banco de dados.
        if ($cliente && Hash::check($request->senha, $cliente->id_senha)) {

            // DEU CERTO: Inicia a sessão e guarda os dados do usuário
            $request->session()->regenerate(); // Medida de segurança
            $request->session()->put('usuario_id', $cliente->id_cliente);
            $request->session()->put('usuario_nome', $cliente->nm_cliente);
            $request->session()->put('email', $cliente->ds_email);
            $request->session()->put('cpf', $cliente->nmr_cpf);
            
            // ✅ BUSCA O ENDEREÇO DO CLIENTE
            $endereco = Endereco::where('id_cliente', $cliente->id_cliente)->first();
            
            if ($endereco) {
                $request->session()->put('cep', $endereco->nmr_cep);
                $request->session()->put('logradouro', $endereco->nm_logradouro);
                $request->session()->put('numero', $endereco->id_numero);
                $request->session()->put('complemento', $endereco->ds_complemento);
                $request->session()->put('bairro', $endereco->nm_bairro);
                $request->session()->put('cidade', $endereco->nm_cidade);
                $request->session()->put('estado', $endereco->nm_estado);
            }
            
            // Redireciona para a página de boas-vindas com uma mensagem de sucesso
            return redirect()->route('produtos.index')->with('success', 'Login realizado com sucesso!');
        }

        // DEU ERRADO: Se a verificação falhar, volta para a tela de login
        // com uma mensagem de erro. A view já está preparada para exibir isso.
        return back()->withErrors([
            'email' => 'As credenciais fornecidas estão incorretas.',
        ])->onlyInput('email'); // 'onlyInput' faz o email não apagar do campo

        
    }


    /**
     * Método para FAZER LOGOUT do usuário.
     * É chamado pela rota POST /logout.
     */
    public function logout(Request $request)
    {
        // 1. LIMPA OS DADOS DA SESSÃO: Remove as informações do usuário
        $request->session()->forget('usuario_id');
        $request->session()->forget('usuario_nome');
        $request->session()->forget('email');
        $request->session()->forget('cpf');
        
        // ✅ REMOVE DADOS DE ENDEREÇO
        $request->session()->forget('cep');
        $request->session()->forget('logradouro');
        $request->session()->forget('numero');
        $request->session()->forget('complemento');
        $request->session()->forget('bairro');
        $request->session()->forget('cidade');
        $request->session()->forget('estado');
        
        // 2. INVALIDA A SESSÃO: Destrói completamente a sessão atual
        $request->session()->invalidate();
        
        // 3. REGENERA O TOKEN: Medida de segurança contra CSRF
        $request->session()->regenerateToken();
        
        // 4. REDIRECIONA: Volta para a página de login com mensagem de sucesso
        return redirect()->route('login')->with('success', 'Você saiu com sucesso!');
    }
}