<?php

namespace App\Http\Controllers;

use App\Models\Endereco;
use Illuminate\Http\Request;
use App\Models\Carrinho;
use App\Models\Cliente;

class EnderecoController extends Controller
{
    /* ============================================================
        LISTAR ENDEREÇOS DO CLIENTE
    ============================================================ */
    public function show()
    {
        $clienteId = session('usuario_id');

        if (!$clienteId) {
            return redirect()->route('login')
                ->with('error', 'Faça login para acessar seus endereços.');
        }

        $enderecos = Endereco::where('id_cliente', $clienteId)->get();

        return view('endereco.endereco', compact('enderecos'));
    }

    /* ============================================================
        ABRIR FORMULÁRIO DE EDIÇÃO
    ============================================================ */
    public function edit($id)
    {
        $clienteId = session('usuario_id');

        if (!$clienteId) {
            return redirect()->route('login')
                ->with('error', 'Faça login para editar o endereço.');
        }

        $endereco = Endereco::where('id_cliente', $clienteId)
            ->where('id_endereco', $id)
            ->firstOrFail();

        return view('endereco.editar', compact('endereco'));
    }

    /* ============================================================
        ATUALIZAR ENDEREÇO
    ============================================================ */
    public function update(Request $request, $id)
    {
        $clienteId = session('usuario_id');

        if (!$clienteId) {
            return redirect()->route('login')
                ->with('error', 'Faça login para atualizar o endereço.');
        }

        $request->validate([
            'nm_logradouro' => 'required|string|max:250',
            'id_numero' => 'required|string|max:10',
            'ds_complemento' => 'nullable|string|max:100',
            'nm_bairro' => 'required|string|max:100',
            'nm_cidade' => 'required|string|max:100',
            'nm_estado' => 'required|string|max:2',
            'nmr_cep' => 'required|string|max:8',
        ]);

        $endereco = Endereco::where('id_cliente', $clienteId)
            ->where('id_endereco', $id)
            ->firstOrFail();

        $endereco->update($request->all());

        return redirect()->route('endereco.show')
            ->with('success', 'Endereço atualizado!');
    }

    /* ============================================================
        EXCLUIR ENDEREÇO
    ============================================================ */
    public function destroy($id)
    {
        $clienteId = session('usuario_id');

        if (!$clienteId) {
            return redirect()->route('login')
                ->with('error', 'Faça login para excluir o endereço.');
        }

        $endereco = Endereco::where('id_cliente', $clienteId)
            ->where('id_endereco', $id)
            ->firstOrFail();

        $endereco->delete();

        return redirect()->route('endereco.show')
            ->with('success', 'Endereço excluído com sucesso!');
    }

    /* ============================================================
        CADASTRAR NOVO ENDEREÇO
    ============================================================ */
    public function store(Request $request)
    {
        $clienteId = session('usuario_id');

        if (!$clienteId) {
            return redirect()->route('login')
                ->with('error', 'Faça login para cadastrar um endereço.');
        }

        $request->validate([
            'nm_logradouro' => 'required|string|max:250',
            'id_numero' => 'required|string|max:10',
            'ds_complemento' => 'nullable|string|max:100',
            'nm_bairro' => 'required|string|max:100',
            'nm_cidade' => 'required|string|max:100',
            'nm_estado' => 'required|string|max:2',
            'nmr_cep' => 'required|string|max:8',
        ]);

        // Limite de 3 endereços
        if (Endereco::where('id_cliente', $clienteId)->count() >= 3) {
            return redirect()->route('endereco.show')
                ->withErrors('Você já tem 3 endereços cadastrados.');
        }

        Endereco::create([
            'id_cliente'    => $clienteId,
            'nm_logradouro' => $request->nm_logradouro,
            'id_numero'     => $request->id_numero,
            'ds_complemento'=> $request->ds_complemento,
            'nm_bairro'     => $request->nm_bairro,
            'nm_cidade'     => $request->nm_cidade,
            'nm_estado'     => $request->nm_estado,
            'nmr_cep'       => $request->nmr_cep,
        ]);

        return redirect()->route('endereco.show')
            ->with('success', 'Endereço cadastrado!');
    }
}
