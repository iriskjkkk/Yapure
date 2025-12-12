<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    CadastroController,
    LoginController,
    ClienteController,
    CarrinhoController,
    ProdutoController,
    EnderecoController,
    ContaController,
    ReclameController,
    PixController,
    CaixaController,
    FavoritoController,
    AdmPedidoController,
    HistoricoController
};

/*
|--------------------------------------------------------------------------
| Logout
|--------------------------------------------------------------------------
*/
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Produtos
|--------------------------------------------------------------------------
*/
Route::get('/', [ProdutoController::class, 'index'])->name('produtos.index');

Route::get('/', [ProdutoController::class, 'index'])->name('produtos.index');
Route::get('/produto/{produto}', [ProdutoController::class, 'show'])->name('produto.show');
Route::get('/produtos/criar', [ProdutoController::class, 'create'])->name('produtos.create'); // ADM
Route::post('/produtos', [ProdutoController::class, 'store'])->name('produtos.store');
Route::put('/produtos/{produto}', [ProdutoController::class, 'update'])->name('produtos.update');
Route::delete('/produtos/{produto}', [ProdutoController::class, 'destroy'])->name('produtos.destroy');
Route::get('/produtos/pesquisar', [ProdutoController::class, 'pesquisar'])->name('produtos.pesquisar');

/*
|--------------------------------------------------------------------------
| Carrinho
|--------------------------------------------------------------------------
*/
Route::post('/carrinho/adicionar', [CarrinhoController::class, 'add'])->name('carrinho.add');
Route::get('/carrinho', [CarrinhoController::class, 'index'])->name('carrinho');
Route::delete('/carrinho/clear', [CarrinhoController::class, 'clear'])->name('carrinho.clear');
Route::put('/carrinho/atualizar', [CarrinhoController::class, 'update'])->name('carrinho.update');
Route::delete('/carrinho/remover/{id}', [CarrinhoController::class, 'remove'])->name('carrinho.remove');

/*
|--------------------------------------------------------------------------
| Cadastro e Login
|--------------------------------------------------------------------------
*/
Route::get('/cadastro', [CadastroController::class, 'index'])->name('cadastro');
Route::post('/cadastro', [CadastroController::class, 'store'])->name('cadastro.store');

Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate'])->name('login.auth');

Route::post('/verificar-email-real', [CadastroController::class, 'verificarEmailReal'])->name('verificar.email.real');
Route::post('/verificar-cpf', [CadastroController::class, 'verificarCPF'])->name('verificar.cpf');

/*
|--------------------------------------------------------------------------
| Páginas de usuário autenticado (middleware cliente)
|--------------------------------------------------------------------------
*/
Route::middleware(['cliente'])->group(function () {

    // Perfil e compras
    Route::get('/perfil', [ClienteController::class, 'dashboard'])->name('perfil');
    Route::get('/compras', [ClienteController::class, 'compras'])->name('usuario.compras');

    // Caixa
    Route::get('/caixa', [CaixaController::class, 'caixa'])->name('caixa.index');
    Route::post('/caixa/processar', [CaixaController::class, 'processar'])->name('caixa.processar');
    Route::post('/caixa/atualizar', [CaixaController::class, 'atualizar'])->name('caixa.atualizar');
    Route::post('/caixa/excluir', [CaixaController::class, 'excluir'])->name('caixa.excluir');
    Route::post('/caixa/frete', [CaixaController::class, 'calcularFrete'])->name('caixa.frete');
    Route::post('/caixa/frete', [CaixaController::class, 'calcularFrete'])->name('calcular.frete');



    

    // Conta e dados
    Route::get('/conta', [ContaController::class, 'show'])->name('conta.show');
    Route::get('/dados', [ContaController::class, 'dados'])->name('dados');

    // Endereços
    Route::get('/enderecos', [EnderecoController::class, 'show'])->name('endereco.show');
    Route::get('/endereco/editar/{id}', [EnderecoController::class, 'edit'])->name('endereco.edit');
    Route::put('/endereco/editar/{id}', [EnderecoController::class, 'update'])->name('endereco.update');
    Route::post('/endereco', [EnderecoController::class, 'store'])->name('endereco.store');
    Route::delete('/endereco/{id}', [EnderecoController::class, 'destroy'])->name('endereco.destroy');

    /*
    |--------------------------------------------------------------------------
    | Favoritos
    |--------------------------------------------------------------------------
    */
    Route::get('/favoritos', [FavoritoController::class, 'index'])->name('favoritos');
    Route::post('/favoritos/{produto_id}', [FavoritoController::class, 'store'])->name('favoritos.store');
    Route::delete('/favoritos/{produto_id}', [FavoritoController::class, 'destroy'])->name('favoritos.destroy');


    // Listar favoritos
    Route::get('/favoritos', [FavoritoController::class, 'index'])
        ->name('favoritos.index');

    // Adicionar produto aos favoritos
    Route::post('/favoritos/{produto_id}', [FavoritoController::class, 'store'])
        ->name('favoritos.store');

    // Remover produto dos favoritos
    Route::delete('/favoritos/{produto_id}', [FavoritoController::class, 'destroy'])
        ->name('favoritos.destroy');

        Route::post('/pagamento/pix', [PixController::class, 'pagarPix'])->name('pix.pagar');
});

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/
Route::prefix('adm')->group(function() {
    Route::get('/', fn() => view('criar'))->name('adm.dashboard');
    Route::get('/pedidos', [AdmPedidoController::class, 'index'])->name('adm.pedidos');
    Route::get('/pedidos/confirmar/{id}', [AdmPedidoController::class, 'confirmarPagamento'])->name('adm.pedidos.confirmar');
});

/*
|--------------------------------------------------------------------------
| Páginas públicas
|--------------------------------------------------------------------------
*/
Route::get('/welcome', fn() => view('index'))->name('welcome');
Route::get('/reclame', [ReclameController::class, 'index'])->name('reclame');
Route::post('/reclame', [ReclameController::class, 'enviar'])->name('reclame.enviar');
 

// Página do caixa


// Calcular frete
Route::post('/caixa/frete', [CaixaController::class, 'calcularFrete'])->name('caixa.frete');

Route::get('/historico', function () { $historico = session()->get('historico_compras', []); return view('historico', compact('historico'));})->name('historico');
Route::post('/pix/salvar-historico', [CaixaController::class, 'salvarHistoricoPix'])->name('pix.salvarHistorico');
Route::post('/salvar-historico', [CaixaController::class, 'salvarHistorico'])->name('salvar.historico');



 




Route::get('/produtos', [ProdutoController::class, 'index'])->name('produtos.index');
Route::get('/produtos/categoria/{categoria}', [ProdutoController::class, 'categoria'])->name('produtos.categoria');






